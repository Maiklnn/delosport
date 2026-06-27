<?php
defined('_JEXEC') or die;
JHtml::addIncludePath(JPATH_COMPONENT . '/helpers');
JLoader::register('FieldsHelper', JPATH_ADMINISTRATOR . '/components/com_fields/helpers/fields.php');
$context = 'com_content.article';
$article = $this->item;
$id     = $this->item->id;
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
$model->setState('list.ordering', 'title');
$articles = $model->getItems();
$assocParam = (JLanguageAssociations::isEnabled() && $params->get('show_associations'));
JHtml::_('behavior.caption');
?>

<div class="container">
    <div class="article_page">
        <div class="row">
            <div class="col-12">
                <h1> <?php echo $article->title; ?> </h1>
              
                
            </div>
            <div class="col-12">
                <div class="chips">
                    <?
                    foreach ($articles as $article):
                        if($article->state>0){
                            if($article->id==$id){
                                echo '<a href="'.JRoute::_(ContentHelperRoute::getArticleRoute($article->id, $article->catid, $article->language)).'" class="active">'.$article->title.'</a>';
                            }
                            else{
                                echo '<a href="'.JRoute::_(ContentHelperRoute::getArticleRoute($article->id, $article->catid, $article->language)).'">'.$article->title.'</a>';
                            }
                        }
                    endforeach; 
                    ?>
                </div>
            </div>
        </div>       
            <? if(strlen($this->item->text)>5){
                echo '<div class="col=12"><div class="content" style="margin-bottom:40px;">'.$this->item->text.'</div></div>';
             } ?>
            <?
            foreach ($articles as $article):
                if($article->id==$id):
                    $areas=json_decode(FieldsHelper::getFields('com_content.article', $article, true)[0]->rawvalue);
                    if(!empty($areas)){
                    foreach ($areas as $area):?>
                    <div class="box">                    
                        <div class="row g-0">
                            <div class="col-12 col-xl-4">
                                <div class="image" style="background-image:url('<? echo $area->area_image;?>');"></div>
                            </div>
                            <div class="col-12 col-xl-8">
                                <div class="content item">
                                    <h4 class="title"><span class="hidden"><? echo $article->title.". "; ?></span><? echo $area->area_name;?></h4>
                                    <p><strong><? echo $area->area_desc;?></strong></p>
                                    <p class="address"><? echo $area->area_address;?></p>
                                    <p class="phone>"><? echo $area->area_phone;?></p>
                                    <div class="data hidden"><? echo $area->area_address." ".$area->area_phone;?></div>
                                    <? if (strlen($area->area_link)>5){?>
                                    <a class="link" href="<? echo $area->area_link;?>">Забронировать</a>
                                    <? }
                                    else {?>
                                    <a class="link book">Забронировать</a>
                                    <? } ?>
                                </div>
                            </div>
                        </div>
                    </div>                    
                    <?
                    endforeach;
                    } else {
                        echo "<div class='empty'>Нет доступных площадок.</div>";
                    }
                endif;
            endforeach;
            ?>            

    </div>
</div>