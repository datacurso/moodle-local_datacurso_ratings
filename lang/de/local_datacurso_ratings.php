<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin strings are defined here.
 *
 * @package     local_datacurso_ratings
 * @category    string
 * @copyright   Josue <josue@datacurso.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['actions'] = 'Aktionen';
$string['activities'] = 'Aktivitäten';
$string['activity'] = 'Aktivität';
$string['activityratingsreport'] = 'Bewertungsbericht für Aktivitäten/Ressourcen';
$string['addfeedback'] = 'Neuer Kommentar oder vordefinierte Antwort';
$string['aianalysisquotanote'] = 'Die KI-Analyse-Schaltflächen für eine Aktivität, einen Kurs und die gesamte Website teilen sich ein Anfragekontingent pro Nutzer: Jeder Klick verbraucht eine Anfrage. Ist das Kontingent aufgebraucht, nennt die Meldung die Uhrzeit des nächsten möglichen Versuchs.';
$string['allcategories'] = 'Alle Kategorien';
$string['allcourses'] = 'Alle Kurse';
$string['analysisresult'] = 'KI-Analyseergebnis';
$string['approval'] = 'Genehmigung';
$string['avglength'] = 'Durchschnittliche Länge';
$string['cachedef_recommendations'] = 'Zwischengespeicherte Kursempfehlungsdaten';
$string['cancel'] = 'Abbrechen';
$string['clear'] = 'Löschen';
$string['comment'] = 'Kommentar';
$string['commentlabel'] = 'Haben Sie zusätzliche Kommentare?';
$string['commentplaceholder'] = 'Schreiben Sie hier Ihren Kommentar... (optional)';
$string['comments'] = 'Kommentare';
$string['course'] = 'Kurs';
$string['csvfilename'] = 'bewertungsbericht';
$string['csvfilenamecourse'] = 'kursbericht';
$string['currentstats'] = 'Aktuelle Statistiken';
$string['datacurso_ratings:generateanalysisactivity'] = 'Aktivitäts-KI-Analyse erstellen';
$string['datacurso_ratings:generateanalysiscourse'] = 'Kurs-KI-Analyse erstellen';
$string['datacurso_ratings:rate'] = 'Aktivitäten bewerten';
$string['datacurso_ratings:viewcoursereport'] = 'Aktivitätsbewertungsberichte anzeigen';
$string['date'] = 'Datum';
$string['detailedreport'] = 'Detaillierter Bericht';
$string['dislike'] = 'Gefällt mir nicht';
$string['dislikeactivitie'] = 'Aktivität gefällt mir nicht';
$string['dislikes'] = 'Gefällt mir nicht';
$string['enableforcourse'] = 'Bewertungen für diesen Kurs aktivieren';
$string['enableforcourse_help'] = 'Ermöglicht es Teilnehmern, Aktivitäten in diesem Kurs zu bewerten.';
$string['error_ai_request_limit'] = 'Sie haben das Limit für KI-Anfragen erreicht, oder eine andere Ihrer Anfragen läuft noch. Bitte versuchen Sie es später erneut.';
$string['errorrating'] = 'Fehler, Sie können derzeit nicht bewerten. Bitte versuchen Sie es später erneut.';
$string['existingfeedback'] = 'Vorhandene Kommentare';
$string['exportcsv'] = 'CSV exportieren';
$string['feedbackdeleted'] = 'Phrase erfolgreich gelöscht';
$string['feedbacklabel'] = 'Senden Sie uns Ihr Feedback (optional)';
$string['feedbackplaceholder'] = 'Beschreiben Sie Ihre Erfahrung...';
$string['feedbackprivacynotice'] = 'Ihr Name wird nicht mit Ihrem Kommentar gesendet, und die Namen von Personen des Kurses sowie E-Mail-Adressen darin werden verborgen, bevor eine KI ihn analysiert. Ein einzelner kleingeschriebener Name oder der Name einer Person außerhalb des Kurses wird möglicherweise nicht erkannt. Bitte geben Sie keine persönlichen Daten an.';
$string['feedbackresponses'] = 'Feedback-Antworten';
$string['feedbacksaved'] = 'Kommentar erfolgreich gespeichert';
$string['filterplaceholder'] = 'Nach Kurs, Aktivität oder Kommentar filtern...';
$string['frequentwords'] = 'Häufige Wörter';
$string['generalsettings'] = 'Allgemeine Einstellungen';
$string['generatecommentai'] = 'KI-Analysekommentare generieren';
$string['generatecommentaicourse'] = 'KI-Kursanalyse generieren';
$string['generatecommentaierror'] = 'KI-Analyse konnte nicht generiert werden...';
$string['generatecommentaiglobal'] = 'Globale KI-Analyse generieren';
$string['generatecommentaiprocess'] = 'Generiere Analyse mit KI...';
$string['getstarted'] = 'Loslegen';
$string['getstarteddescription'] = 'Sobald Studierende mit der Bewertung von Aktivitäten und Ressourcen beginnen, erscheint ihr Feedback hier in vollständigen Berichten.';
$string['globalreportsummary'] = 'Zusammenfassung des globalen Berichts';
$string['globalsatisfaction'] = 'Globale Zufriedenheit';
$string['gotopage'] = 'Gehe zu Seite:';
$string['hidecomments'] = 'Kommentare ausblenden';
$string['like'] = 'Gefällt mir';
$string['likeactivitie'] = 'Aktivität gefällt mir';
$string['likecomment'] = 'Kommentar (optional)';
$string['likes'] = 'Gefällt mir';
$string['loading'] = 'Lädt...';
$string['managefeedback'] = 'Vordefinierte Antworten verwalten';
$string['managefeedbackdislike'] = 'Vordefinierte "Gefällt mir nicht"-Antworten 👎';
$string['managefeedbacklike'] = 'Vordefinierte "Gefällt mir"-Antworten 👍';
$string['maxcommentlength'] = 'Maximum character limit for student comments';
$string['maxcommentlength_desc'] = 'Maximum number of characters allowed in the free-text comment field of the rating widget. Default: 200.';
$string['negativecomments'] = 'Negative Kommentare';
$string['next'] = 'Weiter';
$string['nocomments'] = 'Keine Kommentare';
$string['nocommentsfound'] = 'Keine Kommentare gefunden';
$string['nodata'] = 'Keine Daten im Bericht verfügbar.';
$string['nodataavailable'] = 'Keine Daten verfügbar';
$string['nodatadescription'] = 'Es wurden noch keine Bewertungen für die Aktivitäten in diesem Kurs eingereicht.';
$string['nofeedback'] = 'Es wurden noch keine Kommentare hinzugefügt';
$string['noglobaldataavailable'] = 'Keine globalen Daten verfügbar';
$string['noglobaldatadescription'] = 'Es wurden noch keine Bewertungen für Aktivitäten in allen Kursen eingereicht.';
$string['noratings'] = 'Keine Bewertungen';
$string['nostatsavailable'] = 'Noch keine Statistiken verfügbar. Bewertungen erscheinen hier, sobald Studierende mit der Bewertung beginnen.';
$string['of'] = 'von';
$string['pages'] = 'Seiten';
$string['pluginname'] = 'Aktivitätsbewertung mit KI';
$string['positivecomments'] = 'Positive Kommentare';
$string['previous'] = 'Zurück';
$string['print'] = 'Drucken';
$string['privacy:metadata:datacurso_ai'] = 'Bewertungskommentare werden ohne ihren Autor und ohne Benutzer-ID an den Datacurso-KI-Dienst gesendet, um eine Analyse der Kommentare zu erstellen. Die Namen von Personen des Kurses und E-Mail-Adressen innerhalb eines Kommentars werden vor dem Senden ersetzt; ein einzelner kleingeschriebener Name oder der Name einer Person außerhalb des Kurses wird möglicherweise nicht erkannt. Der Dienst kann einen Kommentar keinem Teilnehmer zuordnen.';
$string['privacy:metadata:datacurso_ai:activity'] = 'Der Name der bewerteten Aktivität.';
$string['privacy:metadata:datacurso_ai:activity_type'] = 'Der Typ des bewerteten Aktivitätsmoduls.';
$string['privacy:metadata:datacurso_ai:approvalpercent'] = 'Der Prozentsatz positiver Bewertungen der Aktivität.';
$string['privacy:metadata:datacurso_ai:course'] = 'Der vollständige Name des Kurses, zu dem die bewertete Aktivität gehört.';
$string['privacy:metadata:datacurso_ai:feedback'] = 'Der Freitextkommentar, den der Teilnehmer mit der Bewertung geschrieben hat, ohne Autor. Die Namen von Personen des Kurses und E-Mail-Adressen darin werden vor dem Senden ersetzt.';
$string['privacy:metadata:datacurso_ai:lang'] = 'Die Sprache des Benutzers, der die Analyse anfordert. Wird vom Datacurso-KI-Anbieter jeder Anfrage hinzugefügt.';
$string['privacy:metadata:datacurso_ai:rating'] = 'Die Stimme (gefällt mir oder gefällt mir nicht) jedes Kommentars, ohne Autor gesendet.';
$string['privacy:metadata:datacurso_ai:service_retention'] = 'Der Datacurso-KI-Dienst verarbeitet jede Anfrage im Arbeitsspeicher und speichert die Kommentare nicht, dort gibt es also nichts zu löschen. Die Dienste speichern die Zähler des Nutzungslimits und die technischen Einträge jeder Anfrage unter dem Pseudonym der Person, die sie stellt; der Datacurso-KI-Anbieter (Version 2.5.1 oder höher) löscht und exportiert sie über die Datenschutz-API. Ein noch offener Limitzähler bleibt bis zum Ende seines Zeitfensters erhalten, außer wenn das Konto gelöscht wird. Der Verbrauch jeder Anfrage wird mit demselben Pseudonym für die Abrechnung im Guthabenverzeichnis des Datacurso-Shops erfasst und aufbewahrt, solange die Lizenz besteht. Das Löschen und Exportieren dieses Verzeichnisses erfolgt standardmäßig nicht automatisch, sondern wird unter Angabe des Pseudonyms beim Datacurso-Support angefordert. Das Pseudonym ist für alle Anfragen einer Person auf dieser Website absichtlich gleich, weil das Nutzungslimit pro Person gezählt wird.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'Der Code dieser Website. Wird vom Datacurso-KI-Anbieter jeder Anfrage hinzugefügt.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'Die Webadresse dieser Website. Wird vom Datacurso-KI-Anbieter jeder Anfrage hinzugefügt.';
$string['privacy:metadata:datacurso_ai:totals'] = 'Die Summen der positiven und negativen Bewertungen und die Zustimmungsprozente pro Aktivität (Kursanalyse) oder für die gesamte Website (globale Analyse), mit den Namen der Kurse und Aktivitäten.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Der pseudonyme Code des Benutzers, der die KI-Analyse anfordert (nie der Autor eines Kommentars). Wird vom Datacurso-KI-Anbieter hinzugefügt.';
$string['privacy:metadata:local_datacurso_ratings'] = 'Speichert Benutzerbewertungen und Kommentare zu Kursmodulen.';
$string['privacy:metadata:local_datacurso_ratings:categoryid'] = 'Die mit der Bewertung verbundene Kategorie.';
$string['privacy:metadata:local_datacurso_ratings:cmid'] = 'Das mit der Bewertung verbundene Kursmodul.';
$string['privacy:metadata:local_datacurso_ratings:courseid'] = 'Der mit der Bewertung verbundene Kurs.';
$string['privacy:metadata:local_datacurso_ratings:feedback'] = 'Optionaler Kommentar zur Bewertung.';
$string['privacy:metadata:local_datacurso_ratings:rating'] = 'Der numerische Wert der vom Benutzer abgegebenen Bewertung.';
$string['privacy:metadata:local_datacurso_ratings:timecreated'] = 'Datum, an dem die Bewertung erstellt wurde.';
$string['privacy:metadata:local_datacurso_ratings:timemodified'] = 'Datum der letzten Änderung der Bewertung.';
$string['privacy:metadata:local_datacurso_ratings:userid'] = 'ID des Benutzers, der die Bewertung eingereicht hat.';
$string['privacy:subcontext:ratings'] = 'Bewertungen';
$string['rateactivity'] = 'Diese Aktivität bewerten';
$string['ratedactivities'] = 'Bewertete Aktivitäten';
$string['ratedthanks'] = 'Vielen Dank für Ihre Bewertung!';
$string['rating'] = 'Bewertung';
$string['ratingsaved'] = 'Bewertung erfolgreich gespeichert!';
$string['ratingsdisabled'] = 'Bewertungen sind für diese Aktivität deaktiviert.';
$string['ratingsreport'] = 'Allgemeiner Bewertungsbericht';
$string['ratingsreporttitle'] = 'Bewertungsbericht';
$string['records'] = 'Einträge';
$string['refresh'] = 'Aktualisieren';
$string['reports'] = 'Berichte und Statistiken';
$string['reports_desc'] = 'Bewertungsstatistiken und -berichte anzeigen';
$string['reportsummary'] = 'Berichtszusammenfassung';
$string['satisfaction'] = 'Zufriedenheitsindex';
$string['savefeedback'] = 'Kommentar speichern';
$string['searchactivities'] = 'Aktivitäten suchen...';
$string['searchcategories'] = 'Kategorien suchen';
$string['searchcourses'] = 'Kurse suchen';
$string['searchincomments'] = 'In Kommentaren suchen';
$string['send'] = 'Senden';
$string['settingstitle'] = 'Allgemeine Einstellungen';
$string['showcourses'] = 'Kurse anzeigen:';
$string['showing'] = 'Seite anzeigen';
$string['studentfeedback'] = 'Studierenden-Feedback';
$string['task_skipped_plugindisabled'] = 'Das Plugin ist im Datacurso-KI-Anbieter deaktiviert; die Aufgabe wird übersprungen.';
$string['task_updaterecommendationscache'] = 'Kursempfehlungs-Cache aktualisieren';
$string['total'] = 'gesamt';
$string['totalactivities'] = 'Aktivitäten gesamt';
$string['totalcomments'] = 'Kommentare gesamt';
$string['totalcourses'] = 'Kurse gesamt';
$string['totalratings'] = 'Bewertungen gesamt';
$string['type'] = 'Typ';
$string['unsupportedmodule'] = 'Dieser Aktivitätstyp unterstützt keine Bewertungen.';
$string['viewactivity'] = 'Aktivität anzeigen';
$string['viewcomments'] = 'Kommentare anzeigen';
