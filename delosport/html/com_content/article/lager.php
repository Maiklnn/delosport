<?php
defined('_JEXEC') or die;

// Получение доступа к объекту статьи
$article = $this->item;

// Получение пользовательских полей статьи
JLoader::register('FieldsHelper', JPATH_ADMINISTRATOR . '/components/com_fields/helpers/fields.php');
$fields = FieldsHelper::getFields('com_content.article', $article, true);

// Функция для поиска пользовательского поля по его ID
function getFieldById($fields, $id) {
    foreach ($fields as $field) {
        if ($field->id == $id) {
            return $field->rawvalue; // Используйте rawvalue для сохранения HTML
        }
    }
    return null;
}


// Получение значений пользовательских полей
$bannerHeadval = getFieldById($fields, 32);
$bannerImgUrl = getFieldById($fields, 33);

// Извлечение URL изображения
$bannerTextVal = getFieldById($fields, 34);
$lastYear = getFieldById($fields, 36);
$progrText = getFieldById($fields, 37);


$programmLagJson = getFieldById($fields, 38); // Получаем JSON-данные
$programms = json_decode($programmLagJson, true);


$costLagJson = getFieldById($fields, 39); // Получаем JSON-данные
$costs = json_decode($costLagJson, true);

$galleryLagJson = getFieldById($fields, 40); // Получаем JSON-данные
$galleries = json_decode($galleryLagJson, true);
JHtml::_('behavior.caption');
?>
<script  src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
<script>
function changeTab(event, tabId) {
    var buttons = document.querySelectorAll('.programm .tab-button');
    var panes = document.querySelectorAll('.programm .tab-pane');

    buttons.forEach(function(button) {
        button.classList.remove('active');
    });

    panes.forEach(function(pane) {
        pane.classList.remove('active');
    });

    if (event && event.currentTarget) {
        event.currentTarget.classList.add('active');
    }

    var activePane = document.getElementById(tabId);
    if (activePane) {
        activePane.classList.add('active');
    }
}

window.changeTab = changeTab;
</script>

<div class=" lager">
    <div class="banner"  style="background:url('<?php echo $bannerImgUrl ?>') no-repeat; background-size: cover; background-position: center;">
        <div class="container">
            <h1><?php echo $bannerHeadval ?></h1>
            <p><? echo $bannerTextVal ?></p>
            <img src="/templates/delosport/img/logo.svg" alt="">
            <a class="button zak">Оставить заявку</a>
        </div>

    </div>

<div class="container">



<div class="lastYear">
        <?php echo $lastYear; ?>
    </div>
    <div class="programm">
    <div class="text">
    <?php echo $progrText; ?>
    </div>
        <?php


echo "<div class='tab-buttons'>";

$first = true;
foreach ($programms as $index => $programm) {
    $buttonText = htmlspecialchars($programm['button']);
    $dates = htmlspecialchars($programm['date']);
    // Создание кнопки вкладки
    echo "<button class='tab-button" . ($first ? " active" : "") . "' onclick='changeTab(event, \"tab$index\")'>$buttonText <br> <span class='date'>($dates)</span></button>";
    $first = false;
}

echo "</div><div class='tab-content'>";

$first = true;
foreach ($programms as $index => $programm) {
    $programmName = htmlspecialchars($programm['button']);
    $imageUrl = htmlspecialchars($programm['image']);
    $dates = htmlspecialchars($programm['date']);
    $ageGroup = htmlspecialchars($programm['age']);
    $description = $programm['programm']; // Предполагается, что description может содержать HTML

    // Содержимое вкладки
    echo "<div id='tab$index' class='tab-pane" . ($first ? " active" : "") . "'>";
    echo "<div class='img'><img src='/$imageUrl' alt='Изображение программы'></div>";
    echo "<div class='block'>";
    echo "<h3>$programmName</h3>";
    echo "<p class='calendar'>Даты: $dates</p>";
    echo "<p class='age'>Возраст: $ageGroup</p>";
    echo "<div class='text'>$description</div>"; // Вывод HTML без экранирования

    echo "<a class='button zak'>Оставить заявку</a>";

    echo "</div></div>";
    $first = false;
}

echo "</div>";
?>


    </div>
    <div class="cost ">
        <h2>Стоимость пакетов</h2>

        <?php if (!empty($costs)): ?>
            <?php foreach ($costs as $cost): ?>
                <div class="block">
                <h3><?php echo htmlspecialchars($cost['head']); ?></h3>
                        <p><?php echo htmlspecialchars($cost['text']); ?></p>
                        </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
    <div class="gallery ">
        <h2>Детский клуб в ДелоСпорт это:</h2>

        <?php if (!empty($galleries)): ?>
            <?php foreach ($galleries as $gallery): ?>

                <a class="img" href="<?php echo htmlspecialchars($gallery['img']); ?>" data-fancybox=""><img src="<?php echo htmlspecialchars($gallery['img']); ?>" alt=""></a>


            <?php endforeach; ?>
        <?php endif; ?>

    </div>

<div class="formLager" style="">
            <div class="lager_body col-md-6">
                <div class="lager_header">
                    <h3>Оставить заявку</h3>
                </div>

                <div class="lager_content">
                    <form class="lager_form">
                        <label for="lager_name">Ваше имя <span class="red">*</span></label>
                        <input id="lager_name" type="text"/>
                        <label for="lager_phone">Номер телефона <span class="red">*</span></label>
                        <input id="lager_phone" type="text"/>
                        <label for="lager_text">Пожелание</label>
                <input id="lager_text" type="text"/>
                        <a id="lager_submit">Отправить</a>
                        <div class="input">
                        <input type="checkbox" class="custom-checkbox" id="app_m" name="app" value="yes" >
                        <label for="app_m"><span>Вы соглашаетесь с <a href="https://делоспорт.рф/images/pdf/personal_confidential_2.pdf" target="_blank">политикой конфиденциальности.</a></span></label>
                        </div>
                        <div class="input">
                        <input type="checkbox" class="custom-checkbox" id="app_m_cookie" name="app" value="yes" >
                        <label for="app_m_cookie"><span>Вы даёте своё <a href="https://xn--d1acsmafifm.xn--p1ai/images/pdf/personal_confidential.pdf" target="_blank">согласие на обработку персональных данных.</a></span></label>
                        </div>

                    </form>
                </div>
            </div>
        </div>
        <div class="success_lager" style="display:none;">
            <div class="lager_body">
                <div class="lager_header">
                    <h3>Заявка отправлена</h3>
                    <a class="lager_close"></a>
                </div>
				<div class="lager_modal_content order_content">
					<p>Мы получили вашу заявку. Скоро вам позвонит администратор.</p>
					<p>Спасибо, что выбираете ДелоСпорт!</p><br/>
					<a class="lager_exit">Закрыть</a>
				</div>


            </div>
        </div>
</div>
<div class="lager_modal" style="display:none;">
    <div class="lager_modal_body">
        <div class="lager_modal_header">
            <h3>Заявка на бронирование</h3>
            <a class="lager_modal_close"></a>
        </div>

        <div class="lager_modal_content">
            <form class="lager_modal_form">
                <label for="lager_modal_name">Ваше имя <span class="red">*</span></label>
                <input id="lager_modal_name" type="text"/>
                <label for="lager_modal_phone">Номер телефона <span class="red">*</span></label>
                <input id="lager_modal_phone" type="text"/>
                <label for="lager_modal_text">Пожелание</label>
                <input id="lager_modal_text" type="text"/>
                
                <a id="lager_modal_submit">Отправить</a>
                <div class="input">
                        <input type="checkbox" class="custom-checkbox" id="app" name="app" value="yes" >
                        <label for="app"><span>Вы соглашаетесь с <a href="https://делоспорт.рф/images/pdf/personal_confidential_2.pdf" target="_blank">политикой конфиденциальности.</a></span></label>

                        </div>
                        <div class="input">
                        <input type="checkbox" class="custom-checkbox" id="app_cookie" name="app" value="yes" >
                        <label for="app_cookie"><span>Вы даёте своё <a href="https://xn--d1acsmafifm.xn--p1ai/images/pdf/personal_confidential.pdf" target="_blank">согласие на обработку персональных данных.</a></span></label>
                        </div>
            </form>
        </div>
    </div>
</div>
<div class="success_lager_modal" style="display:none;">
    <div class="lager_modal_body">
        <div class="lager_modal_header">
            <h3>Заявка отправлена</h3>
            <a class="lager_modal_close"></a>
        </div>
        <div class="lager_modal_content order_content">
                <p>Мы получили вашу заявку. Скоро вам позвонит администратор.</p>
                <p>Спасибо, что выбираете ДелоСпорт!</p><br/>
                <a class="lager_modal_exit">Закрыть</a>
        </div>
    </div>
</div>
</div>


<script>


    jQuery(".book").click(function() {
        var lager_desc  = jQuery(this).closest('.item').find('.data').text();
        var lager_desc  = lager_desc.replace(/ +(?= )/g,'');

    });
    jQuery('#lager_name').on('keyup', function() {
        if (this.value.length>=2){
            jQuery(this).css('border','1px solid #EEE');
        }
    });
    jQuery('#lager_phone').on('keyup', function() {
        if (this.value.length>=10){
            jQuery(this).css('border','1px solid #EEE');
        }
    });
    jQuery("#lager_submit").click(function() {
    var error = 0;
    var lager_name = jQuery("#lager_name").val();
    var lager_phone = jQuery("#lager_phone").val();
    var lager_title = "<?php echo addslashes($this->item->title); ?>";
    // Вывод данных в консоль перед отправкой
    console.log({
        lager_name: lager_name,
        lager_phone: lager_phone,
        lager_title:lager_title

    });

    if (lager_name.length < 2) {
        jQuery("#lager_name").css('border', '1px solid #FF6767');
        error = 1;
    }
    if (lager_phone.length < 10) {
        jQuery("#lager_phone").css('border', '1px solid #FF6767');
        error = 1;
    }
    let cb1 = jQuery("#app_m");
let cb2 = jQuery("#app_m_cookie");

if (!cb1.is(":checked")) {
    cb1.addClass("custom-checkbox-error");
    error = 1;
} else {
    cb1.removeClass("custom-checkbox-error");
}

if (!cb2.is(":checked")) {
    cb2.addClass("custom-checkbox-error");
    error = 1;
} else {
    cb2.removeClass("custom-checkbox-error");
}

    if (error == 1) {
        return; // Прекращаем выполнение функции
    } else {
        jQuery.ajax({
            type: "POST",
            data: {
                lager_name: lager_name,
                lager_phone: lager_phone,
                lager_title
            },
            url: '<?php echo JURI::root(); ?>lager.php',
            success: function() {
                ym(91009578, 'reachGoal', 'formsend');
                jQuery(".success_lager").show();
            },
            error: function() {
                alert('К сожалению произошла ошибка :(\nПопробуйте ещё раз или позвоните нам.');
            }
        });
    }
});
jQuery(".lager_close").click(function() {
                jQuery(".success_lager").hide();
            });
            jQuery(".lager_exit").click(function() {
                jQuery(".success_lager").hide();
            });
		</script>




<script>

    jQuery(".zak").click(function() {
        var lager_modal_desc  = jQuery(this).closest('.item').find('.data').text();
        var lager_modal_desc  = lager_modal_desc.replace(/ +(?= )/g,'');
        jQuery(".lager_modal").show();
    });
    jQuery('#lager_modal_name').on('keyup', function() {
        if (this.value.length>=2){
            jQuery(this).css('border','1px solid #EEE');
        }
    });
    jQuery('#lager_modal_phone').on('keyup', function() {
        if (this.value.length>=10){
            jQuery(this).css('border','1px solid #EEE');
        }
    });
    jQuery("#lager_modal_submit").click(function() {
        var error       = 0;
        var lager_modal_name  = jQuery("#lager_modal_name").val();
        var lager_modal_phone = jQuery("#lager_modal_phone").val();
        var lager_modal_title = "<?php echo addslashes($this->item->title); ?>";
        console.log({
            lager_modal_name: lager_modal_name,
            lager_modal_phone: lager_modal_phone,
            lager_modal_title: lager_modal_title
        });
        if (lager_modal_name.length<2){
            jQuery("#lager_modal_name").css('border','1px solid #FF6767');
            var error   = 1;
        }
        if (lager_modal_phone.length<10){
            jQuery("#lager_modal_phone").css('border','1px solid #FF6767');
            var error   = 1;
        }
        // Проверка чекбоксов
// Проверка чекбоксов (модальная форма)
let cb3 = jQuery("#app");
let cb4 = jQuery("#app_cookie");

if (!cb3.is(":checked")) {
    cb3.addClass("custom-checkbox-error");
    error = 1;
} else {
    cb3.removeClass("custom-checkbox-error");
}

if (!cb4.is(":checked")) {
    cb4.addClass("custom-checkbox-error");
    error = 1;
} else {
    cb4.removeClass("custom-checkbox-error");
}

if (error == 1){
    return;
}

        else {
            jQuery.ajax({
                type: "POST",
                data: {
                    lager_modal_name  : lager_modal_name,
                    lager_modal_phone : lager_modal_phone,
                    lager_modal_title : lager_modal_title
                },
                url: '<? echo JURI::root(); ?>lager_modal.php',success: function () {
                    jQuery(".lager_modal").hide();
                      ym(91009578,'reachGoal','formsend');
                    jQuery(".success_lager_modal").show();
                },
                    error: function (){
                        alert('К сожалению произошла ошибка :('+'\n'+'Попробуйте ещё раз или позвоните нам.');
                    }
            });
        }
    });
    jQuery(".lager_modal_close").click(function() {
        jQuery(".lager_modal").hide();
        jQuery("#lager_modal_data_header").text('');
        jQuery("#lager_modal_data_text").text('');
    });
    jQuery(".lager_modal_exit").click(function() {
        jQuery(".success_lager_modal").hide();
        jQuery("#lager_modal_data_header").text('');
        jQuery("#lager_modal_data_text").text('');
    });

</script>
