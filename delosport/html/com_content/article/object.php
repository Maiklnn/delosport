<?php
defined('_JEXEC') or die;
JHtml::addIncludePath(JPATH_COMPONENT . '/helpers');
JLoader::register('FieldsHelper', JPATH_ADMINISTRATOR . '/components/com_fields/helpers/fields.php');
$context = 'com_content.article';
$article = $this->item;
$fields = FieldsHelper::getFields($context, $article, true);
$params  = $this->item->params;
$images  = json_decode($this->item->images);
$image   = $images->image_intro;
$title   = $this->item->title;
$urls    = json_decode($this->item->urls);
$canEdit = $params->get('access-edit');
$user    = JFactory::getUser();
$info    = $params->get('info_block_position', 0);
$assocParam = (JLanguageAssociations::isEnabled() && $params->get('show_associations'));
$date       = JHtml::_('date', $this->item->displayDate, 'd.m.Y');
$secid = $this->item->catid;
$category = JCategories::getInstance('Content')->get($secid);
$cat_img = $category->getParams()->get('image');
$cat_title = $this->item->category_title;
$cat_text = $category->description;
$model = JModelLegacy::getInstance('Articles', 'ContentModel', array('ignore_request' => true));
$model->setState('params', JFactory::getApplication()->getParams());
$model->setState('filter.category_id', $secid);
$articles = $model->getItems();
$assocParam = (JLanguageAssociations::isEnabled() && $params->get('show_associations'));

JHtml::_('behavior.caption');
?>

<div class="cat_cover" style="background-image:url('<? echo $image; ?>');">
    <div class="darker">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1><? echo $title; ?></h1>
                    <div class="text">
                      <? echo $this->item->text; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="tabs">
                <?
                
                $n = 0;
                foreach ($fields as $field):
                    $active='';
                    if ($n==0){$active=' active';}
                    echo '<a class="title'.$active.'" id="tablink-'.$field->id.'">'.$field->group_title.'</a>';
                    $n++;
                endforeach;
                ?>
            </div>
            <div class="tabsbox">
                <? 
                //считаем блоки
                $n = 0;
                foreach ($fields as $field): 
                    //первый блок активен
                    $active=''; if ($n==0){$active='active';}
                    //забираем данные полей
                    $farray = json_decode($field->rawvalue);
                ?>
                <div id="tabbox-<? echo $field->id;?>" class="<? echo $active;?>">
                    
                    <? //структура комплекса
                    if($field->id==3):?>
                        <div class="row">
                            <? foreach ($farray as $fitem): ?>
                            <div class="col-12 col-xl-4">
                                <div class="item">
                                    <a  class="image" style="background-image:url('<? echo $fitem->image;?>');" href="<? echo $fitem->image;?>" data-fancybox=""></a>
                                    <div class="title"><? echo $fitem->title;?></div>
                                    <div class="description"><? echo $fitem->description;?></div>
                                </div>
                            </div>
                            <? endforeach; ?>
                        </div>
                    <? endif; ?>
                    
                    <? //услуги
                    if($field->id==4):?>
                        <div class="row">
                            <? foreach ($farray as $fitem): ?>
                            <div class="col-12 col-xl-4">
                                <div class="item">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="image" style="background-image:url('<? echo $fitem->image;?>');"></div>
                                        </div>
                                        <div class="col-12 col-xl-8">
                                            <div class="title"><? echo $fitem->title;?></div>
                                            <div class="description"><? echo $fitem->description;?></div> 
                                            <div class="data hidden"><? echo $title; echo '<br/>'; echo $this->item->text; ?></div> 
                                        </div>
                                        <div class="col-12 col-xl-4">
                                            <? if (strlen($fitem->link)>5){?>
                                            <a class="link" href="<? echo $fitem->link;?>">Забронировать</a>
                                            <? }
                                            else { ?>
                                            <a class="link book">Забронировать</a>
                                            <? } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <? endforeach; ?>
                        </div>
                    <? endif; ?>
                    
                    <? //услуги
                    if($field->id==5):?>
                        <div class="row">
                            <? echo ($field->rawvalue);?>
                        </div>
                    <? endif; ?>                    
                    
                    <? //услуги
                    if($field->id==31):?>
                        <div class="row">
                            <? echo ($field->rawvalue);?>
                        </div>
                    <? endif; ?>  
                    
                    <? 
                     
                     
                    if($field->id==7):?>
                        <?
                      $document = JFactory::getDocument();
                      $renderer = $document->loadRenderer('module');
                      $module = JModuleHelper::getModule('mod_team', 'Команда общий');
                      $params = array('style' => 'xhtml');

                      // Проверка наличия модуля и его отображение
                      if (!empty($module)) {
                          echo $renderer->render($module, $params);
                      }
                      ?>
                    <? endif; ?>
                    
                    <? //контакты
                    if($field->id==12):
                    $values = json_decode($field->rawvalue);
                    $values = $values->contacts0;
                    ?>
                        <div class="row">
                            <div class="col-12 col-xl-6">
                                <div class="row item">
                                <? foreach ($values as $key=>$value):?>
                                    <? if (strpos($value,'iframe')==false):?>
                                    <div class="col-12 col-lg-3">
                                        <div class="label"><? echo $key;?></div>
                                    </div>
                                    <div class="col-12 col-lg-9">
                                        <div class="value"><? echo $value;?></div>
                                    </div>             
                                    <? endif; ?>
                                <? endforeach; ?>
                                </div>
                            </div>
                            <div class="col-12 col-xl-6">
                                <? foreach ($values as $key=>$value):?>
                                    <? if (strpos($value,'iframe')==true):?>
                                        <? echo $value; ?>    
                                    <? endif; ?>
                                <? endforeach; ?>
                            </div>
                        </div>
                    <? endif; ?>
                </div>
                <? 
                //считаем +1 блок
                $n++;
                endforeach; ?>
            </div>

        </div>
    </div>
</div>

<script>
// Функция для транслитерации строки в URL-слаг
function transliterate(text) {
    // Здесь можно расширить список замен для улучшения транслитерации
    var replacements = {
        ' ':'-', 'а':'a', 'б':'b', 'в':'v', 'г':'g', 'д':'d', 'е':'e',
        'ё':'e', 'ж':'zh', 'з':'z', 'и':'i', 'й':'y', 'к':'k', 'л':'l',
        'м':'m', 'н':'n', 'о':'o', 'п':'p', 'р':'r', 'с':'s', 'т':'t',
        'у':'u', 'ф':'f', 'х':'h', 'ц':'ts', 'ч':'ch', 'ш':'sh', 'щ':'sch',
        'ъ':'', 'ы':'y', 'ь':'', 'э':'e', 'ю':'yu', 'я':'ya'
    };
    
    return text.toLowerCase().split('').map(function(char) {
        return replacements[char] || char;
    }).join('').replace(/[^-a-z0-9]/g, ''); // Удалить все неподходящие символы
}

jQuery(document).ready(function($) {
    // Сохраняем исходный URL страницы при загрузке
    var originalUrl = window.location.pathname;

    $(".tabs a").click(function(e) {
        e.preventDefault();

        var tabText = $(this).text().trim();
        var tabSlug = transliterate(tabText);

        $(".tabs .active").removeClass("active");
        $(this).addClass("active");

        var activeBoxId = $(this).attr('id').replace('tablink-', '');
        $(".tabsbox .active").removeClass("active");
        $("#tabbox-" + activeBoxId).addClass("active");

        // Формируем новый URL, используя исходный URL и добавляя к нему транслитерированный сегмент вкладки
        var newUrl = originalUrl.replace(/\/$/, "") + "?tab=" + tabSlug; // Удаляем слэш на конце, если есть

        // Обновляем URL в адресной строке
        if (history.pushState) {
            history.pushState({id: activeBoxId}, null, newUrl);
        } else {
            window.location.hash = tabSlug;
        }
    });

    // Обработка навигации с помощью кнопок "Вперёд" и "Назад" браузера
    $(window).on('popstate', function(e) {
        var path = window.location.pathname.split('/').pop();
        $(".tabs a").each(function() {
            var tabSlug = transliterate($(this).text().trim());
            if(tabSlug === path) {
                $(this).click();
            }
        });
    });

    // Активация вкладки на основе текущего URL при загрузке страницы
    var path = window.location.pathname.split('/').pop();
    if(path) {
        $(".tabs a").each(function() {
            var tabSlug = transliterate($(this).text().trim());
            if(tabSlug === path) {
                $(this).click();
            }
        });
    }
});
</script>
<script>
jQuery(document).ready(function($) {
    // Функция для активации вкладки на основе параметра 'tab' из URL
    function activateTabFromUrl() {
        // Создаем объект URLSearchParams для работы с параметрами URL
        var urlParams = new URLSearchParams(window.location.search);
        // Получаем значение параметра 'tab'
        var tabSlug = urlParams.get('tab');

        if(tabSlug) {
            $(".tabs a").each(function() {
                // Для каждой вкладки проверяем, совпадает ли её транслитерированный slug с параметром 'tab'
                var tabText = $(this).text().trim();
                var currentTabSlug = transliterate(tabText);
                if(currentTabSlug === tabSlug) {
                    // Если совпадение найдено, кликаем по вкладке для её активации
                    $(this).click();
                }
            });
        }
    }

    // Вызываем функцию активации вкладки при загрузке страницы
    activateTabFromUrl();

    
});
</script>
  <script defer src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>








