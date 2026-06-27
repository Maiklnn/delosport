<?php
defined('_JEXEC') or die;
JHtml::_('bootstrap.tooltip');
$lang  = JFactory::getLanguage();


// Get custom fields
JLoader::register('FieldsHelper', JPATH_ADMINISTRATOR . '/components/com_fields/helpers/fields.php');
$context = 'com_content.article';
?>
<div class="rent_box">
    <?php foreach ($this->items[$this->parent->id] as $id => $item) : ?>
    <?
    $model = JModelLegacy::getInstance('Articles', 'ContentModel', array('ignore_request' => true));
    $model->setState('params', JFactory::getApplication()->getParams());
    $model->setState('filter.category_id', $item->id);
    $articles = $model->getItems();
    ?>
    <div class="row category">
        <div class="col-12">
            <h5><?php echo $this->escape($item->title); ?></a></h5>
        </div>
        <div class="col-12">
            <?php echo JHtml::_('content.prepare', $item->description, '', 'com_content.categories'); ?>
        </div>
        <div class="col-12 rent_items">
            <div class="row g-1">
                <? foreach($articles as $article):
                if ($article->state > 0) {?>
                <? $image = json_decode($article->images)->image_intro;
                $fields = FieldsHelper::getFields($context, $article, true);
                ?>
                <? foreach ($fields as $field):?>
                <? if ($field->name == 'type'):?>
                <? $types = $field->rawvalue; ?>
                    <? 
                    $class = '';                    
                    if (is_array($types)){
                        foreach ($types as $type):
                            $class .= $type." ";
                        endforeach; 
                    }
                    else {
                        if (strlen($types)>3){
                            $class = $types;
                        }
                        else{
                        $class = 'hidden';
                        }
                    }
                    ?>
                <? endif; ?>
                <? endforeach; ?>
                <div class="col-12 col-xl-3 item <? echo $class;?>">      
                    <a href="<? echo JRoute::_(ContentHelperRoute::getArticleRoute($article->id, $article->catid, $article->language)); ?>">
                        <div class="image" style="background-image:url('<? echo $image?>');">
                            <div class="darker">
                                <div class="title"><? echo $article->title;?></div>
                            </div>
                        </div>
                    </a>
                </div>        
                <? }
                endforeach;?>
            </div>
        </div>
    </div>
	<?php endforeach; ?>
</div>