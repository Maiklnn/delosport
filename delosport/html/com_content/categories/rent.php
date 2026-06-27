<?php
defined('_JEXEC') or die;

JHtml::addIncludePath(JPATH_COMPONENT . '/helpers');
JHtml::_('behavior.caption');
JHtml::_('behavior.core');
// Add strings for translations in Javascript.
JText::script('JGLOBAL_EXPAND_CATEGORIES');
JText::script('JGLOBAL_COLLAPSE_CATEGORIES');
// Get custom fields
JLoader::register('FieldsHelper', JPATH_ADMINISTRATOR . '/components/com_fields/helpers/fields.php');
$context = 'com_content.article';
$fields = FieldsHelper::getFields($context, $this, true);
?>


<div class="container">
    <div class="article_page ">
        <div class="row">
            <div class="col-12">
                <h1> <?php echo $this->escape($this->params->get('page_heading')); ?> </h1>
            </div>
        </div>   
        <div class="row">
            <div class="col-12 tabs" style="margin:0 0 40px 0">
            <? foreach ($fields as $field): 
                if ($field->name == 'type'):
                    $options = $field->fieldparams->get('options');
                    $i=0;
                    foreach ($options as $option):
                        if($i==0){ ?>
                        <a id="<? echo $option->value; ?>" class="active"><? echo $option->name; ?></a>
                        <? } else {?>
                        <a id="<? echo $option->value; ?>"><? echo $option->name; ?></a>
                        <?}
                        $i++;
                    endforeach;
                endif;
               endforeach; ?>
            </div>   
        	<?php
        		echo JLayoutHelper::render('joomla.content.categories_default', $this);
        		echo $this->loadTemplate('items');
        	?>	
        </div>

    </div>
</div>
<script>
    jQuery(".tabs a").click(function() {
        jQuery(".tabs .active").removeClass("active");
        jQuery(this).addClass("active");
        var tabId = jQuery(this).attr('id');
        jQuery(".rent_items .item").addClass("hidden");
        jQuery("."+tabId).removeClass("hidden");
        jQuery(".category .empty").remove();
        jQuery(".category").each(function() {
            if (jQuery(".item",this).not(".hidden").length < 1){
                jQuery(this).append("<div class='empty'>Нет свободных объектов для аренды.</div>");
            }
        });   
    });
    jQuery(".category").each(function() {
        if (jQuery(".item",this).not(".hidden").length < 1){
            jQuery(this).append("<div class='empty'>Нет объектов для аренды.</div>");
        }
    });    

</script>