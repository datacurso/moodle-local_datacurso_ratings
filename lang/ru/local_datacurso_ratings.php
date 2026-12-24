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

$string['actions'] = 'Действия';
$string['activities'] = 'Активности';
$string['activity'] = 'Активность';
$string['activityratingsreport'] = 'Отчет об оценках активностей/ресурсов';
$string['addfeedback'] = 'Новый комментарий или предопределенный ответ';
$string['aianalysisquotanote'] = 'Кнопки ИИ-анализа для элемента курса, курса и всего сайта используют одну общую квоту запросов на пользователя: каждый клик расходует один запрос. Когда квота исчерпана, в сообщении указано время, когда можно повторить попытку.';
$string['allcategories'] = 'Все категории';
$string['allcourses'] = 'Все курсы';
$string['analysisresult'] = 'Результат анализа ИИ';
$string['approval'] = 'Одобрение';
$string['avglength'] = 'Средняя длина';
$string['cachedef_recommendations'] = 'Кэшированные данные рекомендаций курсов';
$string['cancel'] = 'Отменить';
$string['clear'] = 'Очистить';
$string['comment'] = 'Комментарий';
$string['commentlabel'] = 'У вас есть дополнительные комментарии?';
$string['commentplaceholder'] = 'Напишите свой комментарий здесь... (необязательно)';
$string['comments'] = 'Комментарии';
$string['course'] = 'Курс';
$string['csvfilename'] = 'отчет_оценок';
$string['csvfilenamecourse'] = 'отчет_курса';
$string['currentstats'] = 'Текущая статистика';
$string['datacurso_ratings:generateanalysisactivity'] = 'Создать анализ активности с ИИ';
$string['datacurso_ratings:generateanalysiscourse'] = 'Создать анализ курса с ИИ';
$string['datacurso_ratings:rate'] = 'Оценивать активности';
$string['datacurso_ratings:viewcoursereport'] = 'Просматривать отчеты об оценках активностей';
$string['date'] = 'Дата';
$string['detailedreport'] = 'Подробный отчет';
$string['dislike'] = 'Не нравится';
$string['dislikeactivitie'] = 'Не нравится активность';
$string['dislikes'] = 'Не нравится';
$string['enableforcourse'] = 'Включить оценки для этого курса';
$string['enableforcourse_help'] = 'Позволяет студентам оценивать активности этого курса.';
$string['error_ai_request_limit'] = 'Вы достигли лимита запросов к ИИ, или другой ваш запрос ещё выполняется. Повторите попытку позже.';
$string['errorrating'] = 'Ошибка, вы не можете оценить в данный момент. Попробуйте снова позже.';
$string['existingfeedback'] = 'Существующие комментарии';
$string['exportcsv'] = 'Экспортировать CSV';
$string['feedbackdeleted'] = 'Фраза успешно удалена';
$string['feedbacklabel'] = 'Отправьте нам свой комментарий (необязательно)';
$string['feedbackplaceholder'] = 'Опишите свой опыт...';
$string['feedbackprivacynotice'] = 'Ваше имя не отправляется вместе с комментарием, а имена участников курса и адреса электронной почты в нём скрываются перед анализом ИИ. Отдельное имя, написанное со строчной буквы, или имя человека не из курса может быть не распознано. Пожалуйста, не указывайте личные данные.';
$string['feedbackresponses'] = 'Ответы обратной связи';
$string['feedbacksaved'] = 'Комментарий успешно сохранен';
$string['filterplaceholder'] = 'Фильтровать по курсу, активности или комментарию...';
$string['frequentwords'] = 'Частые слова';
$string['generalsettings'] = 'Общие настройки';
$string['generatecommentai'] = 'Создать комментарии анализа ИИ';
$string['generatecommentaicourse'] = 'Создать анализ ИИ курса';
$string['generatecommentaierror'] = 'Не удалось создать анализ ИИ...';
$string['generatecommentaiglobal'] = 'Создать глобальный анализ ИИ';
$string['generatecommentaiprocess'] = 'Создание анализа с помощью ИИ...';
$string['getstarted'] = 'Начать';
$string['getstarteddescription'] = 'Как только студенты начнут оценивать активности и ресурсы, их отзывы появятся здесь в полных отчетах.';
$string['globalreportsummary'] = 'Сводка глобального отчета';
$string['globalsatisfaction'] = 'Глобальная удовлетворенность';
$string['gotopage'] = 'Перейти на страницу:';
$string['hidecomments'] = 'Скрыть комментарии';
$string['like'] = 'Нравится';
$string['likeactivitie'] = 'Нравится активность';
$string['likecomment'] = 'Комментарий (необязательно)';
$string['likes'] = 'Нравится';
$string['loading'] = 'Загрузка...';
$string['managefeedback'] = 'Управлять предопределенными ответами';
$string['managefeedbackdislike'] = 'Предопределенные ответы "Не нравится" 👎';
$string['managefeedbacklike'] = 'Предопределенные ответы "Нравится" 👍';
$string['maxcommentlength'] = 'Maximum character limit for student comments';
$string['maxcommentlength_desc'] = 'Maximum number of characters allowed in the free-text comment field of the rating widget. Default: 200.';
$string['negativecomments'] = 'Негативные комментарии';
$string['next'] = 'Следующий';
$string['nocomments'] = 'Без комментариев';
$string['nocommentsfound'] = 'Комментарии не найдены';
$string['nodata'] = 'В отчете нет доступных данных.';
$string['nodataavailable'] = 'Нет доступных данных';
$string['nodatadescription'] = 'Еще не было отправлено оценок для активностей этого курса.';
$string['nofeedback'] = 'Еще не было добавлено ни одного комментария';
$string['noglobaldataavailable'] = 'Нет глобальных данных';
$string['noglobaldatadescription'] = 'Еще не было отправлено оценок для активностей всех курсов.';
$string['noratings'] = 'Без оценок';
$string['nostatsavailable'] = 'Статистика пока недоступна. Оценки появятся здесь, как только студенты начнут оценивать.';
$string['of'] = 'из';
$string['pages'] = 'страниц';
$string['pluginname'] = 'Оценка активностей с ИИ';
$string['positivecomments'] = 'Позитивные комментарии';
$string['previous'] = 'Предыдущий';
$string['print'] = 'Печать';
$string['privacy:metadata:datacurso_ai'] = 'Комментарии к оценкам отправляются в сервис ИИ Datacurso без автора и идентификатора пользователя для формирования анализа комментариев. Имена участников курса и адреса электронной почты внутри комментария заменяются перед отправкой; отдельное имя со строчной буквы или имя человека не из курса может быть не распознано. Сервис не может связать комментарий со студентом.';
$string['privacy:metadata:datacurso_ai:activity'] = 'Название оцененного элемента курса.';
$string['privacy:metadata:datacurso_ai:activity_type'] = 'Тип оцененного модуля элемента курса.';
$string['privacy:metadata:datacurso_ai:approvalpercent'] = 'Процент положительных оценок элемента курса.';
$string['privacy:metadata:datacurso_ai:course'] = 'Полное название курса, к которому относится оцененный элемент.';
$string['privacy:metadata:datacurso_ai:feedback'] = 'Свободный текстовый комментарий студента к оценке, без автора. Имена участников курса и адреса электронной почты в нём заменяются перед отправкой.';
$string['privacy:metadata:datacurso_ai:lang'] = 'Язык пользователя, запрашивающего анализ. Добавляется поставщиком ИИ Datacurso к каждому запросу.';
$string['privacy:metadata:datacurso_ai:rating'] = 'Голос (нравится или не нравится) каждого комментария, отправляется без автора.';
$string['privacy:metadata:datacurso_ai:service_retention'] = 'Сервис ИИ Datacurso обрабатывает каждый запрос в памяти и не хранит комментарии, поэтому стирать там нечего. Сервисы хранят счётчики лимита использования и технические записи каждого запроса под псевдонимом пользователя, который его делает; провайдер ИИ Datacurso (версии 2.5.1 или новее) удаляет и экспортирует их через API конфиденциальности. Ещё открытый счётчик лимита хранится до конца своего окна, если только учётная запись не удаляется. Потребление каждого запроса записывается под тем же псевдонимом в журнал кредитов магазина Datacurso для выставления счетов и хранится, пока существует лицензия. Удаление и экспорт этого журнала по умолчанию не выполняются автоматически: их запрашивают у поддержки Datacurso с указанием псевдонима. Псевдоним намеренно одинаков во всех запросах пользователя этого сайта, потому что лимит использования считается на человека.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'Код этого сайта. Добавляется поставщиком ИИ Datacurso к каждому запросу.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'Веб-адрес этого сайта. Добавляется поставщиком ИИ Datacurso к каждому запросу.';
$string['privacy:metadata:datacurso_ai:totals'] = 'Итоги отметок «нравится» и «не нравится» и процент одобрения по элементам курса (анализ курса) или по всему сайту (общий анализ) с названиями курсов и элементов.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Псевдонимный код пользователя, запрашивающего анализ ИИ (никогда не автор комментария). Добавляется поставщиком ИИ Datacurso.';
$string['privacy:metadata:local_datacurso_ratings'] = 'Хранит оценки и комментарии пользователей о модулях курса.';
$string['privacy:metadata:local_datacurso_ratings:categoryid'] = 'Категория, связанная с оценкой.';
$string['privacy:metadata:local_datacurso_ratings:cmid'] = 'Модуль курса, связанный с оценкой.';
$string['privacy:metadata:local_datacurso_ratings:courseid'] = 'Курс, связанный с оценкой.';
$string['privacy:metadata:local_datacurso_ratings:feedback'] = 'Необязательный комментарий, предоставленный с оценкой.';
$string['privacy:metadata:local_datacurso_ratings:rating'] = 'Числовое значение оценки, предоставленной пользователем.';
$string['privacy:metadata:local_datacurso_ratings:timecreated'] = 'Дата создания оценки.';
$string['privacy:metadata:local_datacurso_ratings:timemodified'] = 'Дата последнего изменения оценки.';
$string['privacy:metadata:local_datacurso_ratings:userid'] = 'ID пользователя, отправившего оценку.';
$string['privacy:subcontext:ratings'] = 'Оценки';
$string['rateactivity'] = 'Оценить эту активность';
$string['ratedactivities'] = 'Оцененные активности';
$string['ratedthanks'] = 'Спасибо за вашу оценку!';
$string['rating'] = 'Оценка';
$string['ratingsaved'] = 'Оценка успешно сохранена!';
$string['ratingsdisabled'] = 'Оценки отключены для этой активности.';
$string['ratingsreport'] = 'Общий отчет об оценках';
$string['ratingsreporttitle'] = 'Отчет об оценках';
$string['records'] = 'записи';
$string['refresh'] = 'Обновить';
$string['reports'] = 'Отчеты и статистика';
$string['reports_desc'] = 'Просмотр статистики и отчетов об оценках';
$string['reportsummary'] = 'Сводка отчета';
$string['satisfaction'] = 'Индекс удовлетворенности';
$string['savefeedback'] = 'Сохранить комментарий';
$string['searchactivities'] = 'Поиск активностей...';
$string['searchcategories'] = 'Поиск категорий';
$string['searchcourses'] = 'Поиск курсов';
$string['searchincomments'] = 'Поиск в комментариях';
$string['send'] = 'Отправить';
$string['settingstitle'] = 'Общие настройки';
$string['showcourses'] = 'Показать курсы:';
$string['showing'] = 'Показ страницы';
$string['studentfeedback'] = 'Обратная связь студента';
$string['task_skipped_plugindisabled'] = 'Плагин отключён в AI-провайдере Datacurso; задача пропущена.';
$string['task_updaterecommendationscache'] = 'Обновить кэш рекомендаций курсов';
$string['total'] = 'всего';
$string['totalactivities'] = 'Всего активностей';
$string['totalcomments'] = 'Всего комментариев';
$string['totalcourses'] = 'Всего курсов';
$string['totalratings'] = 'Всего оценок';
$string['type'] = 'Тип';
$string['unsupportedmodule'] = 'Этот тип активности не поддерживает оценки.';
$string['viewactivity'] = 'Просмотреть активность';
$string['viewcomments'] = 'Просмотреть комментарии';
