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

$string['actions'] = 'Acciones';
$string['activities'] = 'Actividades';
$string['activity'] = 'Actividad';
$string['activityratingsreport'] = 'Informe de valoraciones de actividades/recursos';
$string['addfeedback'] = 'Nuevo comentario o respuesta predefinida';
$string['aianalysisquotanote'] = 'Los botones de análisis con IA de una actividad, un curso y todo el sitio comparten una sola cuota de solicitudes por usuario: cada clic usa una solicitud. Cuando se agota, el mensaje indica la hora en que puedes volver a intentarlo.';
$string['allcategories'] = 'Todas las categorías';
$string['allcourses'] = 'Todos los cursos';
$string['analysisresult'] = 'Resultado del análisis de IA';
$string['approval'] = 'Aprobación';
$string['avglength'] = 'Longitud promedio';
$string['cachedef_recommendations'] = 'Datos en caché de recomendaciones de cursos';
$string['cancel'] = 'Cancelar';
$string['clear'] = 'Limpiar';
$string['comment'] = 'Comentario';
$string['commentlabel'] = '¿Tienes algún comentario adicional?';
$string['commentplaceholder'] = 'Escribe tu comentario aquí... (opcional)';
$string['comments'] = 'Comentarios';
$string['course'] = 'Curso';
$string['csvfilename'] = 'reporte_valoraciones';
$string['csvfilenamecourse'] = 'reporte_curso';
$string['currentstats'] = 'Estadísticas actuales';
$string['datacurso_ratings:generateanalysisactivity'] = 'Generar análisis de la actividad con IA';
$string['datacurso_ratings:generateanalysiscourse'] = 'Generar análisis del curso con IA';
$string['datacurso_ratings:rate'] = 'Valorar actividades';
$string['datacurso_ratings:viewcoursereport'] = 'Ver informes de valoraciones de actividades';
$string['date'] = 'Fecha';
$string['detailedreport'] = 'Informe detallado';
$string['dislike'] = 'No me gusta';
$string['dislikeactivitie'] = 'No me gusta la actividad';
$string['dislikes'] = 'No me gusta';
$string['enableforcourse'] = 'Habilitar valoraciones para este curso';
$string['enableforcourse_help'] = 'Permite a los estudiantes valorar las actividades de este curso.';
$string['error_ai_request_limit'] = 'Alcanzó el límite de solicitudes de IA o tiene otra solicitud en curso. Inténtelo de nuevo más tarde.';
$string['errorrating'] = 'Error, no puedes valorar en este momento. Inténtalo de nuevo más tarde.';
$string['existingfeedback'] = 'Comentarios existentes';
$string['exportcsv'] = 'Exportar CSV';
$string['feedbackdeleted'] = 'Frase eliminada correctamente';
$string['feedbacklabel'] = 'Envíanos tu comentario (opcional)';
$string['feedbackplaceholder'] = 'Describe tu experiencia...';
$string['feedbackprivacynotice'] = 'Tu nombre no se envía con tu comentario, y los nombres de personas del curso y los correos que escribas en él se ocultan antes de que una IA lo analice. Un nombre suelto en minúscula, o de alguien ajeno al curso, puede no reconocerse. Por favor no incluyas datos personales.';
$string['feedbackresponses'] = 'Respuestas de retroalimentación';
$string['feedbacksaved'] = 'Comentario guardado correctamente';
$string['filterplaceholder'] = 'Filtrar por curso, actividad o comentario...';
$string['frequentwords'] = 'Palabras frecuentes';
$string['generalsettings'] = 'Configuraciones generales';
$string['generatecommentai'] = 'Generar comentarios de análisis IA';
$string['generatecommentaicourse'] = 'Generar análisis IA del curso';
$string['generatecommentaierror'] = 'No se pudo generar el análisis de IA...';
$string['generatecommentaiglobal'] = 'Generar análisis global de IA';
$string['generatecommentaiprocess'] = 'Generando análisis con IA...';
$string['getstarted'] = 'Comenzar';
$string['getstarteddescription'] = 'Una vez que los estudiantes comiencen a valorar actividades y recursos, sus comentarios aparecerán aquí en informes completos.';
$string['globalreportsummary'] = 'Resumen del informe global';
$string['globalsatisfaction'] = 'Satisfacción global';
$string['gotopage'] = 'Ir a la página:';
$string['hidecomments'] = 'Ocultar comentarios';
$string['like'] = 'Me gusta';
$string['likeactivitie'] = 'Me gusta la actividad';
$string['likecomment'] = 'Comentario (opcional)';
$string['likes'] = 'Me gusta';
$string['loading'] = 'Cargando...';
$string['managefeedback'] = 'Gestionar respuestas predefinidas';
$string['managefeedbackdislike'] = 'Respuestas predefinidas “No me gusta” 👎';
$string['managefeedbacklike'] = 'Respuestas predefinidas “Me gusta” 👍';
$string['maxcommentlength'] = 'Maximum character limit for student comments';
$string['maxcommentlength_desc'] = 'Maximum number of characters allowed in the free-text comment field of the rating widget. Default: 200.';
$string['negativecomments'] = 'Comentarios negativos';
$string['next'] = 'Siguiente';
$string['nocomments'] = 'Sin comentarios';
$string['nocommentsfound'] = 'No se encontraron comentarios';
$string['nodata'] = 'No hay datos disponibles en el informe.';
$string['nodataavailable'] = 'No hay datos disponibles';
$string['nodatadescription'] = 'Aún no se han enviado valoraciones para las actividades de este curso.';
$string['nofeedback'] = 'Aún no se ha agregado ningún comentario';
$string['noglobaldataavailable'] = 'No hay datos globales disponibles';
$string['noglobaldatadescription'] = 'Aún no se han enviado valoraciones para ninguna actividad de todos los cursos.';
$string['noratings'] = 'Sin valoraciones';
$string['nostatsavailable'] = 'Aún no hay estadísticas disponibles. Las valoraciones aparecerán aquí una vez que los estudiantes empiecen a valorar.';
$string['of'] = 'de';
$string['pages'] = 'páginas';
$string['pluginname'] = 'Valoración de Actividades con IA';
$string['positivecomments'] = 'Comentarios positivos';
$string['previous'] = 'Anterior';
$string['print'] = 'Imprimir';
$string['privacy:metadata:datacurso_ai'] = 'Los comentarios de las valoraciones se envían al servicio de IA de Datacurso, sin su autor ni su ID de usuario, para generar un análisis de los comentarios. Los nombres de personas del curso y los correos escritos dentro de un comentario se reemplazan antes del envío; un nombre suelto en minúscula, o de alguien ajeno al curso, puede no reconocerse. El servicio no puede vincular un comentario con un estudiante.';
$string['privacy:metadata:datacurso_ai:activity'] = 'El nombre de la actividad valorada.';
$string['privacy:metadata:datacurso_ai:activity_type'] = 'El tipo del módulo de actividad valorado.';
$string['privacy:metadata:datacurso_ai:approvalpercent'] = 'El porcentaje de valoraciones positivas de la actividad.';
$string['privacy:metadata:datacurso_ai:course'] = 'El nombre completo del curso al que pertenece la actividad valorada.';
$string['privacy:metadata:datacurso_ai:feedback'] = 'El comentario de texto libre escrito por el estudiante junto con la valoración, sin su autor. Los nombres de personas del curso y los correos dentro del texto se reemplazan antes del envío.';
$string['privacy:metadata:datacurso_ai:lang'] = 'El idioma del usuario que solicita el análisis. Lo agrega el proveedor de IA de Datacurso a cada petición.';
$string['privacy:metadata:datacurso_ai:rating'] = 'El voto (me gusta o no me gusta) de cada comentario, enviado sin su autor.';
$string['privacy:metadata:datacurso_ai:service_retention'] = 'El servicio de IA de Datacurso procesa cada solicitud en memoria y no guarda los comentarios, así que no hay nada de ellos que borrar allí. Los servicios guardan los contadores del límite de uso y los registros técnicos de cada solicitud con el seudónimo del usuario que la hace; el proveedor de IA de Datacurso (versión 2.5.1 o posterior) los borra y exporta mediante la API de privacidad. Un contador de límite aún abierto se conserva hasta que termina su ventana, salvo que se elimine la cuenta. El consumo de cada solicitud se registra, con el mismo seudónimo, en el libro de créditos de la tienda de Datacurso para la facturación, y se conserva mientras exista la licencia. El borrado y la exportación de ese libro no son automáticos por defecto: se solicitan al soporte de Datacurso, indicando el seudónimo. El seudónimo es el mismo en todas las solicitudes de un usuario de este sitio a propósito, porque el límite de uso se cuenta por persona.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'El código de este sitio. Lo agrega el proveedor de IA de Datacurso a cada petición.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'La dirección web de este sitio. La agrega el proveedor de IA de Datacurso a cada petición.';
$string['privacy:metadata:datacurso_ai:totals'] = 'Los totales de me gusta, no me gusta y porcentajes de aprobación por actividad (análisis de curso) o de todo el sitio (análisis global), con los nombres de curso y de actividad.';
$string['privacy:metadata:datacurso_ai:userid'] = 'El código seudónimo del usuario que solicita el análisis de IA (nunca el autor de un comentario). Lo agrega el proveedor de IA de Datacurso.';
$string['privacy:metadata:local_datacurso_ratings'] = 'Almacena las valoraciones y comentarios de los usuarios sobre los módulos del curso.';
$string['privacy:metadata:local_datacurso_ratings:categoryid'] = 'La categoría relacionada con la valoración.';
$string['privacy:metadata:local_datacurso_ratings:cmid'] = 'El módulo del curso relacionado con la valoración.';
$string['privacy:metadata:local_datacurso_ratings:courseid'] = 'El curso relacionado con la valoración.';
$string['privacy:metadata:local_datacurso_ratings:feedback'] = 'Comentario opcional proporcionado con la valoración.';
$string['privacy:metadata:local_datacurso_ratings:rating'] = 'El valor numérico de la valoración proporcionada por el usuario.';
$string['privacy:metadata:local_datacurso_ratings:timecreated'] = 'Fecha en la que se creó la valoración.';
$string['privacy:metadata:local_datacurso_ratings:timemodified'] = 'Fecha de la última modificación de la valoración.';
$string['privacy:metadata:local_datacurso_ratings:userid'] = 'ID del usuario que envió la valoración.';
$string['privacy:subcontext:ratings'] = 'Valoraciones';
$string['rateactivity'] = 'Valorar esta actividad';
$string['ratedactivities'] = 'Actividades valoradas';
$string['ratedthanks'] = '¡Gracias por tu valoración!';
$string['rating'] = 'Valoración';
$string['ratingsaved'] = '¡Valoración guardada correctamente!';
$string['ratingsdisabled'] = 'Las valoraciones están deshabilitadas para esta actividad.';
$string['ratingsreport'] = 'Informe general de valoraciones';
$string['ratingsreporttitle'] = 'Informe de valoraciones';
$string['records'] = 'registros';
$string['refresh'] = 'Actualizar';
$string['reports'] = 'Informes y estadísticas';
$string['reports_desc'] = 'Ver estadísticas e informes de valoraciones';
$string['reportsummary'] = 'Resumen del informe';
$string['satisfaction'] = 'Índice de satisfacción';
$string['savefeedback'] = 'Guardar comentario';
$string['searchactivities'] = 'Buscar actividades...';
$string['searchcategories'] = 'Buscar categorías';
$string['searchcourses'] = 'Buscar cursos';
$string['searchincomments'] = 'Buscar en comentarios';
$string['send'] = 'Enviar';
$string['settingstitle'] = 'Configuraciones generales';
$string['showcourses'] = 'Mostrar cursos:';
$string['showing'] = 'Mostrando página';
$string['studentfeedback'] = 'Retroalimentación del estudiante';
$string['task_skipped_plugindisabled'] = 'El plugin está deshabilitado en el proveedor de IA de Datacurso; se omite la tarea.';
$string['task_updaterecommendationscache'] = 'Actualizar caché de recomendaciones de cursos';
$string['total'] = 'total';
$string['totalactivities'] = 'Total de actividades';
$string['totalcomments'] = 'Total de comentarios';
$string['totalcourses'] = 'Total de cursos';
$string['totalratings'] = 'Total de valoraciones';
$string['type'] = 'Tipo';
$string['unsupportedmodule'] = 'Este tipo de actividad no admite valoraciones.';
$string['viewactivity'] = 'Ver actividad';
$string['viewcomments'] = 'Ver comentarios';
