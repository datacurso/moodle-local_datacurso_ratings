<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_datacurso_ratings\local;

/**
 * Hides who is named inside a free-text comment before it leaves the site.
 *
 * The comments are sent to the AI service without an author, but the text itself may name the
 * person ("I am Jane Doe of 9B"). The author is known when the comment is read, so their name
 * parts, email address, username and ID number are replaced by placeholders, and any other email
 * address by a generic one. Matching is whole-word and case-insensitive, and also tries the
 * unaccented form of each value.
 *
 * The names of the other people of the course are replaced too. A single name is only taken as such
 * when it starts with a capital letter, because many names are also ordinary words ("Luz", "Rosa");
 * two or more in a row are replaced in any case. Names of people outside the course, a lone name
 * in lowercase and nicknames not stored in the profile cannot be recognised and stay as written.
 *
 * @package    local_datacurso_ratings
 * @copyright  2026 Industria Elearning
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class comment_masker {
    /** @var string Placeholder of the author's name. */
    public const NAME = '[STUDENT_NAME]';

    /** @var string Placeholder of the author's email address. */
    public const EMAIL = '[STUDENT_EMAIL]';

    /** @var string Placeholder of the author's username. */
    public const USERNAME = '[STUDENT_USERNAME]';

    /** @var string Placeholder of the author's ID number. */
    public const IDNUMBER = '[STUDENT_IDNUMBER]';

    /** @var string Placeholder of any other email address. */
    public const OTHER_EMAIL = '[EMAIL]';

    /** @var string Placeholder of the name of another person of the course. */
    public const OTHER_NAME = '[NAME]';

    /** @var string[] Words that join the parts of a name and are never a name on their own. */
    private const PARTICLES = [
        'de', 'del', 'la', 'las', 'los', 'el', 'da', 'das', 'do', 'dos', 'du', 'di',
        'van', 'von', 'der', 'den', 'ter', 'le', 'al', 'bin', 'ibn',
    ];

    /** @var string Sent instead of a text that could not be checked. */
    public const WITHHELD = '[COMMENT_WITHHELD]';

    /** @var int Shortest name part or identifier that is looked for, to avoid hiding common words. */
    private const MINLENGTH = 3;

    /**
     * Mask the identity of the author, and the names of other people, in a comment.
     *
     * @param string $text The comment as stored.
     * @param \stdClass $author Author record with the name fields, email, username and idnumber.
     * @param array $names Words of the names of other people, as returned by name_words().
     * @return string The comment safe to send, or WITHHELD when it could not be checked.
     */
    public static function mask(string $text, \stdClass $author, array $names = []): string {
        if (trim($text) === '') {
            return $text;
        }
        if (!mb_check_encoding($text, 'UTF-8')) {
            return self::WITHHELD;
        }

        // One pass, so a placeholder already written is never searched again (a username such as
        // "student" would otherwise match inside "[STUDENT_NAME]").
        $needles = self::needles($author);
        $result = $text;
        if ($needles !== []) {
            $alternatives = [];
            foreach ($needles as $needle) {
                $alternatives[] = '(' . self::pattern($needle['value'], $needle['email']) . ')';
            }
            $result = preg_replace_callback(
                '/' . implode('|', $alternatives) . '/iu',
                static function (array $match) use ($needles): string {
                    foreach ($needles as $index => $needle) {
                        if (($match[$index + 1] ?? '') !== '') {
                            return $needle['placeholder'];
                        }
                    }
                    return $match[0];
                },
                $text
            );
            if ($result === null) {
                return self::WITHHELD;
            }
        }

        // Any other address written in the text.
        $result = preg_replace('/[\pL\pN._%+\-]+@[\pL\pN.\-]+\.[\pL]{2,}/u', self::OTHER_EMAIL, $result);

        return $result === null ? self::WITHHELD : self::mask_names($result, $names);
    }

    /**
     * The words that make up the names of some people, to look them up in many comments.
     *
     * @param iterable $people Records with the name fields.
     * @return array<string, bool> Words in lowercase and without accents, as keys.
     */
    public static function name_words(iterable $people): array {
        $words = [];
        foreach ($people as $person) {
            foreach (['firstname', 'lastname', 'middlename', 'alternatename'] as $field) {
                $parts = preg_split('/[^\pL\pM]+/u', (string)($person->{$field} ?? ''), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                foreach ($parts as $part) {
                    $words[$part] = true;
                }
            }
        }

        $result = [];
        foreach (array_keys($words) as $word) {
            $word = self::normalise((string)$word);
            if (\core_text::strlen($word) > 1 && !in_array($word, self::PARTICLES, true)) {
                $result[$word] = true;
            }
        }
        return $result;
    }

    /**
     * Replace the names of other people, taking consecutive words as one name.
     *
     * @param string $text
     * @param array $names Words as returned by name_words().
     * @return string
     */
    private static function mask_names(string $text, array $names): string {
        if ($names === []) {
            return $text;
        }
        // A placeholder is matched whole, so its words are never taken for a name.
        $found = preg_match_all(
            '/\[[A-Z_]+\]|(?<![\pL\pM\pN])\pL[\pL\pM]*(?![\pL\pM\pN])/u',
            $text,
            $matches,
            PREG_OFFSET_CAPTURE
        );
        if ($found === false) {
            return self::WITHHELD;
        }

        $runs = [];
        $run = null;
        $previousend = 0;
        foreach ($matches[0] as [$word, $start]) {
            $gap = substr($text, $previousend, $start - $previousend);
            $previousend = $start + strlen($word);
            if ($run !== null && !preg_match('/^[\s\'’\-]+$/u', $gap)) {
                $runs[] = $run;
                $run = null;
            }
            $key = $word[0] === '[' ? '' : self::normalise($word);
            if (isset($names[$key])) {
                $run ??= ['start' => $start, 'words' => 0, 'single' => false];
                $run['words']++;
                $run['end'] = $previousend;
                $run['single'] = \core_text::strlen($word) >= self::MINLENGTH && preg_match('/^\p{Lu}/u', $word);
            } else if ($run !== null && !in_array($key, self::PARTICLES, true)) {
                $runs[] = $run;
                $run = null;
            }
        }
        if ($run !== null) {
            $runs[] = $run;
        }

        foreach (array_reverse($runs) as $run) {
            if ($run['words'] > 1 || $run['single']) {
                $text = substr_replace($text, self::OTHER_NAME, $run['start'], $run['end'] - $run['start']);
            }
        }
        return $text;
    }

    /**
     * A word in the form names are compared in.
     *
     * @param string $word
     * @return string
     */
    private static function normalise(string $word): string {
        return \core_text::strtolower(\core_text::specialtoascii($word));
    }

    /**
     * Build the values to hide, longest first so a full name goes before its parts.
     *
     * @param \stdClass $author
     * @return array[] List of ['value', 'placeholder', 'email'].
     */
    private static function needles(\stdClass $author): array {
        $needles = [];
        $add = static function (string $value, string $placeholder, bool $email = false) use (&$needles): void {
            $value = trim($value);
            if (\core_text::strlen($value) < self::MINLENGTH) {
                return;
            }
            foreach ([$value, \core_text::specialtoascii($value)] as $variant) {
                $needles[$placeholder . '|' . \core_text::strtolower($variant)] = [
                    'value' => $variant,
                    'placeholder' => $placeholder,
                    'email' => $email,
                ];
            }
        };

        $first = trim((string)($author->firstname ?? ''));
        $last = trim((string)($author->lastname ?? ''));
        $add($first . ' ' . $last, self::NAME);
        $add($last . ' ' . $first, self::NAME);
        foreach (['firstname', 'lastname', 'middlename', 'alternatename'] as $field) {
            $value = trim((string)($author->{$field} ?? ''));
            $add($value, self::NAME);
            foreach (preg_split('/[\s\-]+/u', $value, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $part) {
                $add($part, self::NAME);
            }
        }
        $add((string)($author->email ?? ''), self::EMAIL, true);
        $add((string)($author->username ?? ''), self::USERNAME);
        $add((string)($author->idnumber ?? ''), self::IDNUMBER);

        $needles = array_values($needles);
        usort($needles, static fn(array $a, array $b): int => \core_text::strlen($b['value']) <=> \core_text::strlen($a['value']));
        return $needles;
    }

    /**
     * The pattern (without delimiters) matching one value as a standalone word.
     *
     * @param string $value
     * @param bool $email Whether the value is an email address, whose neighbours are not boundaries.
     * @return string
     */
    private static function pattern(string $value, bool $email): string {
        $quoted = preg_quote($value, '/');
        if ($email) {
            return '(?<![\pL\pN._%+\-])' . $quoted . '(?![\pL\pN_%+\-@]|\.[\pL\pN])';
        }
        return '(?<![\pL\pN])' . $quoted . '(?![\pL\pN])';
    }
}
