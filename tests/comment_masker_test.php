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

namespace local_datacurso_ratings;

use local_datacurso_ratings\local\comment_masker;

/**
 * Tests for the masking of the author's identity inside a comment.
 *
 * @package    local_datacurso_ratings
 * @category   test
 * @copyright  2026 Industria Elearning
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_datacurso_ratings\local\comment_masker
 */
final class comment_masker_test extends \advanced_testcase {
    /**
     * Build an author record.
     *
     * @return \stdClass
     */
    private function author(): \stdClass {
        return (object)[
            'firstname' => 'María José', 'lastname' => 'Gómez', 'middlename' => '', 'alternatename' => '',
            'email' => 'mj.gomez@example.org', 'username' => 'student', 'idnumber' => 'A-1234',
        ];
    }

    /**
     * Name, parts, email, username and ID number are replaced.
     */
    public function test_identity_of_the_author_is_replaced(): void {
        $text = 'Soy María José Gómez (Gómez, mj.gomez@example.org), usuario STUDENT, código A-1234.';
        $this->assertSame(
            'Soy [STUDENT_NAME] ([STUDENT_NAME], [STUDENT_EMAIL]), usuario [STUDENT_USERNAME], código [STUDENT_IDNUMBER].',
            comment_masker::mask($text, $this->author())
        );
    }

    /**
     * The unaccented form of the name and any case are recognised.
     */
    public function test_unaccented_and_uppercase_forms_are_replaced(): void {
        $this->assertSame(
            '[STUDENT_NAME] [STUDENT_NAME] y [STUDENT_NAME]',
            comment_masker::mask('maria gomez y GÓMEZ', $this->author())
        );
    }

    /**
     * A name inside a longer word is left alone.
     */
    public function test_names_inside_longer_words_are_kept(): void {
        $author = (object)['firstname' => 'Eva', 'lastname' => 'Rey', 'email' => '', 'username' => '', 'idnumber' => ''];
        $this->assertSame('La evaluación fue [STUDENT_NAME]', comment_masker::mask('La evaluación fue Eva', $author));
    }

    /**
     * Another email address is hidden even when it is not the author's.
     */
    public function test_other_email_addresses_are_hidden(): void {
        $this->assertSame('Escribe a [EMAIL].', comment_masker::mask('Escribe a otro@example.com.', $this->author()));
    }

    /**
     * Text without personal data, and an empty text, are returned unchanged.
     */
    public function test_text_without_identity_is_unchanged(): void {
        $this->assertSame('Muy útil', comment_masker::mask('Muy útil', $this->author()));
        $this->assertSame('', comment_masker::mask('', $this->author()));
    }

    /**
     * A text that cannot be checked is withheld, never sent as written.
     */
    public function test_invalid_utf8_is_withheld(): void {
        $this->assertSame(comment_masker::WITHHELD, comment_masker::mask("Eva\xB1 Gomez", $this->author()));
    }

    /**
     * People of the course other than the author.
     *
     * @return \stdClass[]
     */
    private function others(): array {
        return [
            (object)['firstname' => 'Thiago', 'lastname' => 'Zuluaga Peñaranda', 'middlename' => '', 'alternatename' => ''],
            (object)['firstname' => 'Luz', 'lastname' => 'De la Hoz', 'middlename' => '', 'alternatename' => 'Lucha'],
            (object)['firstname' => 'Student', 'lastname' => 'Name', 'middlename' => '', 'alternatename' => ''],
        ];
    }

    /**
     * The names of other people of the course are replaced, whole or in part.
     *
     * @dataProvider names_of_others_provider
     * @param string $text
     * @param string $expected
     */
    public function test_names_of_other_people_are_replaced(string $text, string $expected): void {
        $this->assertSame($expected, comment_masker::mask($text, $this->author(), comment_masker::name_words($this->others())));
    }

    /**
     * Texts naming other people of the course.
     *
     * @return array[]
     */
    public static function names_of_others_provider(): array {
        return [
            'full name' => ['Thiago Zuluaga Peñaranda me lo explicó.', '[NAME] me lo explicó.'],
            'lowercase and unaccented' => ['lo hice con thiago zuluaga penaranda', 'lo hice con [NAME]'],
            'one name' => ['Gracias, Thiago.', 'Gracias, [NAME].'],
            'uppercase' => ['GRACIAS THIAGO', 'GRACIAS [NAME]'],
            'surname with particles' => ['La profe Luz De la Hoz explica bien', 'La profe [NAME] explica bien'],
            'nickname of the profile' => ['Lucha ayudó', '[NAME] ayudó'],
            'surname first' => ['Zuluaga, Thiago', '[NAME], [NAME]'],
            'common word in lowercase' => ['La luz no se entiende', 'La luz no se entiende'],
            'inside a longer word' => ['Thiagoso', 'Thiagoso'],
            'author and other' => ['María con Thiago', '[STUDENT_NAME] con [NAME]'],
            'placeholders are not searched again' => ['Soy María', 'Soy [STUDENT_NAME]'],
        ];
    }
}
