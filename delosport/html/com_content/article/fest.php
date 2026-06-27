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
<div class="cat_cover" >
<? echo $this->item->text; ?>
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
                                    <div class="image" style="background-image:url('<? echo $fitem->image;?>');"></div>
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
                    
                    <? //стоимость
                    if($field->id==13):
                    $handle = @fopen($field->rawvalue, 'r');
                    ?>
                        <? if(strlen($field->rawvalue)>5){
                        if ($handle){?>
                            <div class="text-center">
                                <a href="<? echo $field->rawvalue; ?>" class="link" style="float:none; font-size:14px; padding:8px 12px; line-height:20px;" target="_blank">Скачать прейскурант</a>
                            </div>
                            <object data="<? echo $field->rawvalue; ?>" type="application/pdf">
                                <iframe src="<? echo $field->rawvalue; ?>"></iframe>
                            </object>
                        <?} else {
                            echo '<div class="empty">PDF файл по ссылке не найден. Проверьте ссылку и убедитесь что файл загружен на сервер.</div>';
                        }
                        } 
                        else { ?>
                            <div class="empty">Укажите ссылку на PDF прайс-листа.</div>
                        <? } ?>
                    <? endif; ?>
                    
                    <? //команда
                    if($field->id==7):?>
                        <div class="row">
                            <? foreach ($farray as $fitem): ?>
                            <div class="col-6 col-sm-4 col-xl-2">
                                <div class="item">
                                    <div class="image" style="background-image:url('<? echo $fitem->image;?>');"></div>
                                    <div class="name"><? echo $fitem->name;?></div>
                                    <div class="description"><? echo $fitem->description;?></div>
                                </div>
                            </div>
                            <? endforeach; ?>
                        </div>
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
    jQuery(".tabs a").click(function() {
        jQuery(".tabs .active").removeClass( "active");
        jQuery(this).addClass( "active");
        var activeBox = jQuery(this).attr('id');
        activeBox = '#'+activeBox.replace('tablink','tabbox')
        jQuery(".tabsbox .active").removeClass( "active");
        jQuery(activeBox).addClass( "active");
    });	
</script>