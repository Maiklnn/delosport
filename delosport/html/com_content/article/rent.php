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
$articles = $model->getItems();
$assocParam = (JLanguageAssociations::isEnabled() && $params->get('show_associations'));
JHtml::_('behavior.caption');
// Получение пользовательского поля с ID 62
// Получение пользовательского поля с ID 62
$customFields = FieldsHelper::getFields('com_content.article', $this->item, true);
$moduleField = array_filter($customFields, fn($field) => $field->id == 62);
$moduleIds = [];

if (!empty($moduleField)) {
    // Разбиваем на массив ID модулей
    $moduleIds = array_map('trim', explode(',', reset($moduleField)->rawvalue));

    // Проверяем, что массив не пустой
    $moduleIds = array_filter($moduleIds, fn($id) => !empty($id));
}

// Функция для загрузки модулей
function renderModulesByIds($ids) {
    if (empty($ids)) {
        // Если массив пуст, ничего не выводим
        return;
    }
    
    foreach ($ids as $id) {
        // Проверяем, существует ли модуль с таким ID
        $module = JModuleHelper::getModuleById($id);
        
        if ($module) {
            // Выводим модуль
            echo JModuleHelper::renderModule($module);
        } else {
            // Модуль не найден или не опубликован, выводим сообщение
            echo "<p>Модуль с ID $id не найден или не опубликован.</p>";
        }
    }
}
?>

<div class="container">
    <div class="article_page rent">
        <div class="row">
            <div class="col-12">
                <h1><?php echo $this->item->parent_title; ?> </h1>
            </div>
        </div>
        <div class="row">
            <div class="col-12 order-0">
                <div class="row header">
                    <div class="col-12 col-xl-8"><h5><?php echo $this->item->title; ?></h5></div>
                    <div class="col-12 col-xl-4 terms">
                    <?
                    foreach ($fields as $field):
                        if ($field->name=='terms' && strlen($field->rawvalue)>5):
                            echo '<a target="_blank" href="'.$field->rawvalue.'">'.$field->title.'</a>';
                        endif;
                    endforeach;
                    ?>
                    </div>
                </div>                
            </div>
            <div class="col-12 col-xl-6 order-3 order-xl-2 details_block">
                    <?
                    foreach ($fields as $field):
                        if ($field->name=='details' && strlen($field->rawvalue)>5):
                        $details= json_decode($field->rawvalue);
                        $data = '';
                        ?>
                        <div class="row details item">
                        <?
                            foreach ($details as $detail):?>
                            <div class="col-4">
                                <div class="label"><? echo $detail->label;?></div>
                            </div>
                            <div class="col-8">
                                <div class="value"><? echo $detail->value;?></div>
                            </div>
                            <?    
                            $data .=  $detail->label.": ";
                            $data .=  $detail->value.". ";
                            endforeach;?>
                            <div class="title hidden"><? echo $this->item->parent_title.": ".$this->item->title; ?></div>
                            <div class="data hidden"><? echo $data; ?></div>
                        <?
                        endif;
                    endforeach;
                    ?>
                    <div class="col-12">             
                    <?
                    foreach ($fields as $field):
                        if($field->name=='details'){
                            
                        }
                        if ($field->name=='link'):
                            if(strlen($field->rawvalue)>5){?>
                            <a class="link" href="<? echo $field->rawvalue; ?>">Арендовать</a>    
                         <? }
                         else{ ?>
                         <a class="link book">Арендовать</a>    
                         <? }
                        endif;
                    endforeach;
                    ?>
                    </div>
                </div>   
            </div>   
            <div class="col-12 col-xl-6 order-2 order-xl-3 gallery">
                <section id="image-carousel" class="splide" aria-label="">
                  <div class="splide__track">
                		<ul class="splide__list">
                		<? if(strlen(json_decode($this->item->images)->image_intro)>5){?>
                        		    <li class="splide__slide">
                          <a href="<? echo json_decode($this->item->images)->image_intro; ?>" data-fancybox="gallery">
                        				<img src="<? echo json_decode($this->item->images)->image_intro; ?>" alt="" />
                          </a>
                        			</li>                		
                		<?}?>
                        <?
                        foreach ($fields as $field):
                            if ($field->name=='images' && strlen($field->rawvalue)>5):
                                $images = json_decode($field->rawvalue);
                                foreach ($images as $image):?>
                        		    <li class="splide__slide">
                                  <a href="<? echo $image->image; ?>" data-fancybox="gallery">
                        				<img src="<? echo $image->image; ?>" alt="" />
                                  </a>
                        			</li>
                        <?
                                endforeach;
                            endif;
                        endforeach;
                        ?>
                		</ul>
                  </div>
                </section>
                <section id="thumbnail-carousel" class="splide">
                    <div class="splide__track">
                	    <ul class="splide__list">
                    	<?
                        foreach ($fields as $field):
                            if ($field->name=='images' && strlen($field->rawvalue)>5):?>
	                     <? if(strlen(json_decode($this->item->images)->image_intro)>5){?>
                        		    <li class="splide__slide">
                        				<img src="<? echo json_decode($this->item->images)->image_intro; ?>" alt="" />
                        			</li>                		
                		<?}                                
                                $images = json_decode($field->rawvalue);
                                foreach ($images as $image):?>
                        		    <li class="splide__slide">
                        				<img src="<? echo $image->image; ?>" alt="" />
                        			</li>
                        <?
                                endforeach;
                            endif;
                        endforeach;
                        ?>
                		</ul>
                    </div>
                </section>
            </div>
        </div>       
    </div>
<?php
if (!empty($moduleIds)) : ?>
    <div class="modules_gallery">
        <h2>Рекомендуем</h2>
        <div class="slider_gallery">
            <?php renderModulesByIds($moduleIds); ?>
        </div>
    </div>
<?php endif; ?>
<script type="text/javascript">
            jQuery(document).ready(function(){
                jQuery('.slider_gallery').slick({
                    dots: true, // Показывать точки навигации
                    infinite: true, // Бесконечная прокрутка
                    speed: 500, // Скорость анимации
                    slidesToShow: 4, // Сколько слайдов показывать
                    slidesToScroll: 1, // Сколько слайдов прокручивать за раз
                    autoplay: false, // Автоматическая прокрутка
                    autoplaySpeed: 10000, // Скорость автоматической прокрутки
                    customPaging: function(slider, i) {
                        return '<button class="123"></button>'; // Пример с номерами страниц
                    },
                    prevArrow: '<button type="button" class="slick-prev"><svg width="14" height="24" viewBox="0 0 14 24"><polyline fill="none" stroke="#000" stroke-width="1.4" points="12.775,1 1.225,12 12.775,23"></polyline></svg></button>',
                    nextArrow: '<button type="button" class="slick-next"><svg width="14" height="24" viewBox="0 0 14 24"><polyline fill="none" stroke="#000" stroke-width="1.4" points="1.225,23 12.775,12 1.225,1"></polyline></svg></button>',
                    responsive: [
                        {
                            breakpoint: 768, // Ширина экрана до 768 пикселей
                            settings: {
                                slidesToShow: 1,
                                arrows: false // Только один слайд
                            }
                        },
                        {
                            breakpoint: 958, // Ширина экрана до 768 пикселей
                            settings: {
                                slidesToShow: 2,
                                arrows: false // Только один слайд
                            }
                        },
                        {
                            breakpoint: 1200, // Ширина экрана до 768 пикселей
                            settings: {
                                arrows: false // Только один слайд
                            }
                        }
                        // Вы можете добавить другие точки останова, если нужно
                    ]
                });
            });

           
        </script>

</div>
<script>
    document.addEventListener( 'DOMContentLoaded', function () {
        var main =
            new Splide('#image-carousel', {
                pagination  : false,
                arrows: false,
            });
        var thumbnails =
            new Splide('#thumbnail-carousel', {
                fixedWidth  : 160,
                fixedHeight : 90,
                gap         : 2,
                rewind      : true,
                pagination  : false,
                isNavigation: true,
                arrows: false,
                breakpoints : {
                    600: {
                    fixedWidth : 60,
                    fixedHeight: 44,
                    },
                },
            } );
        main.sync(thumbnails);
        main.mount();
        thumbnails.mount();    
    });
</script>
<style>
    .splide__slide img {
      width: 100%;
      height: 100%;
    }
    .splide__slide {
      opacity: 0.6;
      margin-bottom: 4px;
      overflow: hidden;
    }
    
    .splide__slide.is-active {
      opacity: 1;
    }
    .splide__track--nav>.splide__list>.splide__slide.is-active, .splide__track--nav>.splide__list>.splide__slide{
        border:none;
    }
</style>
  <script defer src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
