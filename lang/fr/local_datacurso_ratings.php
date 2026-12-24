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

$string['actions'] = 'Actions';
$string['activities'] = 'Activités';
$string['activity'] = 'Activité';
$string['activityratingsreport'] = 'Rapport des évaluations d\'activités/ressources';
$string['addfeedback'] = 'Nouveau commentaire ou réponse prédéfinie';
$string['aianalysisquotanote'] = 'Les boutons d\'analyse par IA d\'une activité, d\'un cours et de tout le site partagent un seul quota de requêtes par utilisateur : chaque clic utilise une requête. Lorsque le quota est épuisé, le message indique l\'heure à laquelle vous pourrez réessayer.';
$string['allcategories'] = 'Toutes les catégories';
$string['allcourses'] = 'Tous les cours';
$string['analysisresult'] = 'Résultat de l\'analyse IA';
$string['approval'] = 'Approbation';
$string['avglength'] = 'Longueur moyenne';
$string['cachedef_recommendations'] = 'Données en cache des recommandations de cours';
$string['cancel'] = 'Annuler';
$string['clear'] = 'Effacer';
$string['comment'] = 'Commentaire';
$string['commentlabel'] = 'Avez-vous des commentaires supplémentaires?';
$string['commentplaceholder'] = 'Écrivez votre commentaire ici... (optionnel)';
$string['comments'] = 'Commentaires';
$string['course'] = 'Cours';
$string['csvfilename'] = 'rapport_evaluations';
$string['csvfilenamecourse'] = 'rapport_cours';
$string['currentstats'] = 'Statistiques actuelles';
$string['datacurso_ratings:generateanalysisactivity'] = 'Générer une analyse de l’activité avec IA';
$string['datacurso_ratings:generateanalysiscourse'] = 'Générer une analyse du cours avec IA';
$string['datacurso_ratings:rate'] = 'Évaluer les activités';
$string['datacurso_ratings:viewcoursereport'] = 'Voir les rapports des évaluations d\'activités';
$string['date'] = 'Date';
$string['detailedreport'] = 'Rapport détaillé';
$string['dislike'] = 'Je n\'aime pas';
$string['dislikeactivitie'] = 'Je n\'aime pas l\'activité';
$string['dislikes'] = 'Je n\'aime pas';
$string['enableforcourse'] = 'Activer les évaluations pour ce cours';
$string['enableforcourse_help'] = 'Permet aux étudiants d\'évaluer les activités de ce cours.';
$string['error_ai_request_limit'] = 'Vous avez atteint la limite de requêtes d’IA, ou une autre de vos requêtes est encore en cours. Veuillez réessayer plus tard.';
$string['errorrating'] = 'Erreur, vous ne pouvez pas évaluer pour le moment. Veuillez réessayer plus tard.';
$string['existingfeedback'] = 'Commentaires existants';
$string['exportcsv'] = 'Exporter CSV';
$string['feedbackdeleted'] = 'Phrase supprimée avec succès';
$string['feedbacklabel'] = 'Envoyez-nous votre commentaire (optionnel)';
$string['feedbackplaceholder'] = 'Décrivez votre expérience...';
$string['feedbackprivacynotice'] = 'Votre nom n\'est pas envoyé avec votre commentaire, et les noms des personnes du cours et les adresses e-mail que vous y écrivez sont masqués avant son analyse par une IA. Un nom isolé en minuscules, ou celui d\'une personne extérieure au cours, peut ne pas être reconnu. Merci de ne pas inclure de données personnelles.';
$string['feedbackresponses'] = 'Réponses de rétroaction';
$string['feedbacksaved'] = 'Commentaire enregistré avec succès';
$string['filterplaceholder'] = 'Filtrer par cours, activité ou commentaire...';
$string['frequentwords'] = 'Mots fréquents';
$string['generalsettings'] = 'Paramètres généraux';
$string['generatecommentai'] = 'Générer des commentaires d\'analyse IA';
$string['generatecommentaicourse'] = 'Générer l\'analyse IA du cours';
$string['generatecommentaierror'] = 'Impossible de générer l\'analyse IA...';
$string['generatecommentaiglobal'] = 'Générer l\'analyse IA globale';
$string['generatecommentaiprocess'] = 'Génération de l\'analyse avec l\'IA...';
$string['getstarted'] = 'Commencer';
$string['getstarteddescription'] = 'Une fois que les étudiants commenceront à évaluer les activités et les ressources, leurs commentaires apparaîtront ici dans des rapports complets.';
$string['globalreportsummary'] = 'Résumé du rapport global';
$string['globalsatisfaction'] = 'Satisfaction globale';
$string['gotopage'] = 'Aller à la page :';
$string['hidecomments'] = 'Masquer les commentaires';
$string['like'] = 'J\'aime';
$string['likeactivitie'] = 'J\'aime l\'activité';
$string['likecomment'] = 'Commentaire (optionnel)';
$string['likes'] = 'J\'aime';
$string['loading'] = 'Chargement...';
$string['managefeedback'] = 'Gérer les réponses prédéfinies';
$string['managefeedbackdislike'] = 'Réponses prédéfinies "Je n\'aime pas" 👎';
$string['managefeedbacklike'] = 'Réponses prédéfinies "J\'aime" 👍';
$string['maxcommentlength'] = 'Maximum character limit for student comments';
$string['maxcommentlength_desc'] = 'Maximum number of characters allowed in the free-text comment field of the rating widget. Default: 200.';
$string['negativecomments'] = 'Commentaires négatifs';
$string['next'] = 'Suivant';
$string['nocomments'] = 'Sans commentaires';
$string['nocommentsfound'] = 'Aucun commentaire trouvé';
$string['nodata'] = 'Aucune donnée disponible dans le rapport.';
$string['nodataavailable'] = 'Aucune donnée disponible';
$string['nodatadescription'] = 'Aucune évaluation n\'a encore été soumise pour les activités de ce cours.';
$string['nofeedback'] = 'Aucun commentaire n\'a encore été ajouté';
$string['noglobaldataavailable'] = 'Aucune donnée globale disponible';
$string['noglobaldatadescription'] = 'Aucune évaluation n\'a encore été soumise pour les activités de tous les cours.';
$string['noratings'] = 'Sans évaluations';
$string['nostatsavailable'] = 'Aucune statistique disponible pour le moment. Les évaluations apparaîtront ici une fois que les étudiants commenceront à évaluer.';
$string['of'] = 'de';
$string['pages'] = 'pages';
$string['pluginname'] = 'Évaluation d\'activités avec IA';
$string['positivecomments'] = 'Commentaires positifs';
$string['previous'] = 'Précédent';
$string['print'] = 'Imprimer';
$string['privacy:metadata:datacurso_ai'] = 'Les commentaires des évaluations sont envoyés au service d\'IA Datacurso, sans leur auteur ni son ID d\'utilisateur, pour générer une analyse des commentaires. Les noms des personnes du cours et les adresses e-mail écrits dans un commentaire sont remplacés avant l\'envoi ; un nom isolé en minuscules, ou celui d\'une personne extérieure au cours, peut ne pas être reconnu. Le service ne peut pas relier un commentaire à un étudiant.';
$string['privacy:metadata:datacurso_ai:activity'] = 'Le nom de l\'activité évaluée.';
$string['privacy:metadata:datacurso_ai:activity_type'] = 'Le type du module d\'activité évalué.';
$string['privacy:metadata:datacurso_ai:approvalpercent'] = 'Le pourcentage d\'évaluations positives de l\'activité.';
$string['privacy:metadata:datacurso_ai:course'] = 'Le nom complet du cours auquel appartient l\'activité évaluée.';
$string['privacy:metadata:datacurso_ai:feedback'] = 'Le commentaire libre rédigé par l\'étudiant avec l\'évaluation, sans son auteur. Les noms des personnes du cours et les adresses e-mail qu\'il contient sont remplacés avant l\'envoi.';
$string['privacy:metadata:datacurso_ai:lang'] = 'La langue de l\'utilisateur qui demande l\'analyse. Ajoutée par le fournisseur d\'IA Datacurso à chaque requête.';
$string['privacy:metadata:datacurso_ai:rating'] = 'Le vote (j\'aime ou je n\'aime pas) de chaque commentaire, envoyé sans son auteur.';
$string['privacy:metadata:datacurso_ai:service_retention'] = 'Le service d’IA de Datacurso traite chaque requête en mémoire et ne conserve pas les commentaires, il n’y a donc rien à y effacer. Les services conservent les compteurs de la limite d’utilisation et les enregistrements techniques de chaque requête sous le pseudonyme de l’utilisateur qui la fait ; le fournisseur d’IA de Datacurso (version 2.5.1 ou ultérieure) les efface et les exporte via l’API de confidentialité. Un compteur de limite encore ouvert est conservé jusqu’à la fin de sa fenêtre, sauf si le compte est supprimé. La consommation de chaque requête est enregistrée, sous le même pseudonyme, dans le registre de crédits de la boutique Datacurso pour la facturation, et y est conservée tant que la licence existe. L’effacement et l’exportation de ce registre ne sont pas automatiques par défaut : ils sont à demander au support de Datacurso en indiquant le pseudonyme. Le pseudonyme est le même pour toutes les requêtes d’un utilisateur de ce site, volontairement, car la limite d’utilisation est comptée par personne.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'Le code de ce site. Ajouté par le fournisseur d\'IA Datacurso à chaque requête.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'L\'adresse web de ce site. Ajoutée par le fournisseur d\'IA Datacurso à chaque requête.';
$string['privacy:metadata:datacurso_ai:totals'] = 'Les totaux de « j\'aime », « je n\'aime pas » et les pourcentages d\'approbation par activité (analyse du cours) ou pour tout le site (analyse globale), avec les noms des cours et des activités.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Le code pseudonyme de l\'utilisateur qui demande l\'analyse par IA (jamais l\'auteur d\'un commentaire). Ajouté par le fournisseur d\'IA Datacurso.';
$string['privacy:metadata:local_datacurso_ratings'] = 'Stocke les évaluations et les commentaires des utilisateurs sur les modules de cours.';
$string['privacy:metadata:local_datacurso_ratings:categoryid'] = 'La catégorie liée à l\'évaluation.';
$string['privacy:metadata:local_datacurso_ratings:cmid'] = 'Le module de cours lié à l\'évaluation.';
$string['privacy:metadata:local_datacurso_ratings:courseid'] = 'Le cours lié à l\'évaluation.';
$string['privacy:metadata:local_datacurso_ratings:feedback'] = 'Commentaire optionnel fourni avec l\'évaluation.';
$string['privacy:metadata:local_datacurso_ratings:rating'] = 'La valeur numérique de l\'évaluation fournie par l\'utilisateur.';
$string['privacy:metadata:local_datacurso_ratings:timecreated'] = 'Date à laquelle l\'évaluation a été créée.';
$string['privacy:metadata:local_datacurso_ratings:timemodified'] = 'Date de la dernière modification de l\'évaluation.';
$string['privacy:metadata:local_datacurso_ratings:userid'] = 'ID de l\'utilisateur qui a soumis l\'évaluation.';
$string['privacy:subcontext:ratings'] = 'Évaluations';
$string['rateactivity'] = 'Évaluer cette activité';
$string['ratedactivities'] = 'Activités évaluées';
$string['ratedthanks'] = 'Merci pour votre évaluation!';
$string['rating'] = 'Évaluation';
$string['ratingsaved'] = 'Évaluation enregistrée avec succès!';
$string['ratingsdisabled'] = 'Les évaluations sont désactivées pour cette activité.';
$string['ratingsreport'] = 'Rapport général des évaluations';
$string['ratingsreporttitle'] = 'Rapport des évaluations';
$string['records'] = 'enregistrements';
$string['refresh'] = 'Actualiser';
$string['reports'] = 'Rapports et statistiques';
$string['reports_desc'] = 'Voir les statistiques et les rapports des évaluations';
$string['reportsummary'] = 'Résumé du rapport';
$string['satisfaction'] = 'Indice de satisfaction';
$string['savefeedback'] = 'Enregistrer le commentaire';
$string['searchactivities'] = 'Rechercher des activités...';
$string['searchcategories'] = 'Rechercher des catégories';
$string['searchcourses'] = 'Rechercher des cours';
$string['searchincomments'] = 'Rechercher dans les commentaires';
$string['send'] = 'Envoyer';
$string['settingstitle'] = 'Paramètres généraux';
$string['showcourses'] = 'Afficher les cours :';
$string['showing'] = 'Affichage de la page';
$string['studentfeedback'] = 'Rétroaction de l\'étudiant';
$string['task_skipped_plugindisabled'] = 'Le plugin est désactivé dans le fournisseur d\'IA Datacurso ; la tâche est ignorée.';
$string['task_updaterecommendationscache'] = 'Mettre à jour le cache des recommandations de cours';
$string['total'] = 'total';
$string['totalactivities'] = 'Total d\'activités';
$string['totalcomments'] = 'Total de commentaires';
$string['totalcourses'] = 'Total de cours';
$string['totalratings'] = 'Total d\'évaluations';
$string['type'] = 'Type';
$string['unsupportedmodule'] = 'Ce type d’activité ne prend pas en charge les évaluations.';
$string['viewactivity'] = 'Voir l\'activité';
$string['viewcomments'] = 'Voir les commentaires';
