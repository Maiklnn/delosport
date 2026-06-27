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
<div class="container">
    <!-- Описание материала -->
    <div class="article_page">
    <div class="material-description ">
        <?php if (!empty($this->item->introtext)) : ?>
            <div class="introtext">
                <?php echo $this->item->introtext; // Вывод краткого описания ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($this->item->fulltext)) : ?>
            <div class="fulltext">
                <?php echo $this->item->fulltext; // Вывод полного текста ?>
            </div>
        <?php endif; ?>
    </div>
<div class="formreference " style="">
    <div class="reference_body col-md-6">
        <div class="reference_header">
            <h3>Оставить заявку</h3>
        </div>

        <div class="reference_content">
            <form class="reference_form" method="POST" enctype="multipart/form-data"> <!-- Добавлен enctype для загрузки файла -->
                <div class="input">

                
                <label for="reference_surname">Фамилия <span class="red">*</span></label>
                <input id="reference_surname" name="reference_surname" type="text" />
                </div>
<div class="input">
                    
               
                <label for="reference_name">Имя <span class="red">*</span></label>
                <input id="reference_name" name="reference_name" type="text" />
                </div><div class="input">
                    
                <label for="reference_patronymic">Отчество</label>
                <input id="reference_patronymic" name="reference_patronymic" type="text" />
                </div><div class="input">
                    
                <label for="reference_phone">Номер телефона <span class="red">*</span></label>
                <input id="reference_phone" name="reference_phone" type="text" />
                </div><div class="input">
                    
                    
                <label for="reference_email">E-mail <span class="red">*</span></label>
                <input id="reference_email" name="reference_email" type="text" />
                </div>
                <!-- Прикрепление файла -->
                <div class="file input"><label for="file_attachment">Прикрепить файл<span class="red">*</span></label>
                <input type="file" id="file_attachment" name="file_attachment" /></div>

                <a id="reference_submit">Отправить</a>

                <div class="approval input">
                    <input type="checkbox" class="custom-checkbox" id="app" name="app" value="yes" checked>
                    <label for="app"><span>Нажимая на кнопку, вы даете <a href="https://xn--d1acsmafifm.xn--p1ai/images/pdf/personal_confidential.pdf">согласие на обработку персональных данных</a></span></label>
                </div>
            </form>
        </div>
    </div>
</div></div>

<!-- Модальное окно успешной отправки -->
<div class="success_reference_modal" style="display:none;">
    <div class="reference_modal_body">
        <div class="reference_modal_header">
            <h3>Заявка отправлена</h3>
            <a class="reference_modal_close"></a>
        </div>
        <div class="reference_modal_content order_content">
            <p>Мы получили вашу заявку. Скоро вам позвонит администратор.</p>
            <p>Спасибо, что выбираете ДелоСпорт!</p><br/>
            <a class="reference_modal_exit">Закрыть</a>
        </div>
    </div>
</div></div>
<script>
jQuery("#reference_submit").click(function() {
    var error = 0;
    var reference_surname = jQuery("#reference_surname").val();
    var reference_name = jQuery("#reference_name").val();
    var reference_patronymic = jQuery("#reference_patronymic").val();
    var reference_phone = jQuery("#reference_phone").val();
    var reference_email = jQuery("#reference_email").val();
    
    var reference_title = "<?php echo addslashes($this->item->title); ?>";
    
    console.log({
        reference_surname: reference_surname,
        reference_name: reference_name,
        reference_patronymic: reference_patronymic,
        reference_phone: reference_phone,
        reference_email: reference_email,
        reference_title: reference_title
    });

    if (reference_name.length < 2) {
        jQuery("#reference_name").css('border', '1px solid #FF6767');
        error = 1;
    }
    if (reference_surname.length < 2) {
        jQuery("#reference_surname").css('border', '1px solid #FF6767');
        error = 1;
    }
    if (reference_phone.length < 10) {
        jQuery("#reference_phone").css('border', '1px solid #FF6767');
        error = 1;
    }
    if (error == 1) {
        return; // Прекращаем выполнение функции
    } else {
        var formData = new FormData(jQuery('.reference_form')[0]); // Собираем данные из формы
        jQuery.ajax({
            type: "POST",
            url: '<?php echo JURI::root(); ?>reference_form.php',
            data: formData,
            processData: false,  // Не обрабатываем данные как обычные
            contentType: false,  // Не указываем contentType, так как это файл
            success: function() {
                ym(91009578, 'reachGoal', 'formsend');
                jQuery(".success_reference_modal").show();
            },
            error: function() {
                alert('К сожалению произошла ошибка :(\nПопробуйте ещё раз или позвоните нам.');
            }
        });
    }
});

jQuery(".reference_close").click(function() {
    jQuery(".success_reference").hide();
});

    jQuery(".reference_modal_close").click(function() {
        jQuery(".reference_modal").hide();
        jQuery("#reference_modal_data_header").text('');
        jQuery("#reference_modal_data_text").text('');
    });
    jQuery(".reference_modal_exit").click(function() {
        jQuery(".success_reference_modal").hide();
        jQuery("#reference_modal_data_header").text('');
        jQuery("#reference_modal_data_text").text('');
    });

</script>