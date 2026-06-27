<?php
defined('_JEXEC') or die;

// Получение доступа к объекту статьи
$article = $this->item;

// Получение пользовательских полей статьи
JLoader::register('FieldsHelper', JPATH_ADMINISTRATOR . '/components/com_fields/helpers/fields.php');
$fields = FieldsHelper::getFields('com_content.article', $article, true);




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
$bannerTextVal = getFieldById($fields, 41);
$lastYear = getFieldById($fields, 36);
$progrText = getFieldById($fields, 37);


$programmLagJson = getFieldById($fields, 38); // Получаем JSON-данные
$programms = json_decode($programmLagJson, true);


$costLagJson = getFieldById($fields, 39); // Получаем JSON-данные
$costs = json_decode($costLagJson, true);

$raspLagJson = getFieldById($fields, 42); // Получаем JSON-данные
$raspisanies = json_decode($raspLagJson, true);

$infrasLagJson = getFieldById($fields, 43); // Получаем JSON-данные
$infrastructs = json_decode($infrasLagJson, true);

$trenLagJson = getFieldById($fields, 44); // Получаем JSON-данные
$treners = json_decode($trenLagJson, true);

$questLagJson = getFieldById($fields, 45); // Получаем JSON-данные
$questions = json_decode($questLagJson, true);

$preimuschestvaLagJson = getFieldById($fields, 61); // Получаем JSON-данные
$preimuschestvas = json_decode($preimuschestvaLagJson, true);

$feedbackLagJson = getFieldById($fields, 46); // Получаем JSON-данные
$feedbacks = json_decode($feedbackLagJson, true);

$infrastructHead = getFieldById($fields, 48);
$feedbackOn = getFieldById($fields, 49);
$costOn = getFieldById($fields, 54);
$raspisanieOn = getFieldById($fields, 55);
$infrastructOn = getFieldById($fields, 56);
$trenersOn = getFieldById($fields, 57);
$faqOn = getFieldById($fields, 58);
$galleryOn = getFieldById($fields, 59);
$preimuschestvaOn = getFieldById($fields, 60);

$galleryLagJson = getFieldById($fields, 40); // Получаем JSON-данные
$galleries = json_decode($galleryLagJson, true);
JHtml::_('behavior.caption');
?>
<script  src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>

<div class="detstvo">

    <div class="banner"  style="background:url('<?php echo $bannerImgUrl ?>') no-repeat; background-size: cover; background-position: center;">
        <div class="container">
            <h1><?php echo $bannerHeadval ?></h1>
            <p><? echo $bannerTextVal ?></p>
            <a class="button zak">Оставить заявку</a>
        </div>
    </div>
    <?php
// Проверяем, есть ли текст и удаляем пробелы в начале и конце строки
if (!empty(trim($this->item->text))) {
    // Если текст существует и не пустой после удаления пробелов, выводим его в контейнере
    echo '<div class="container p100">' . $this->item->text . '</div>';
}
?>

        <?php if ($preimuschestvaOn == 1): ?>
            <?php if (!empty($preimuschestvas)): ?>
                <div class="preimuschestva p100 gray ">
                        <div class="container">
                        <h2>Наши преимущества  </h2>
                            <div class="wrap ">
                                <?php foreach ($preimuschestvas as $preimuschestva): ?>
                                    <div class="about-item ">
                                        <p><?php echo htmlspecialchars($preimuschestva['text']); ?></p>
                                        <img src="<?php echo htmlspecialchars($preimuschestva['img']); ?>" alt="">
                                    </div>
                                <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($preimuschestvaOn == 2): ?>
            <div class="preimuschestva p100 gray ">
                <div class="container">
                    <div class="wrap ">
                        <?php
                            $modules =JModuleHelper::getModules('preim');
                            echo JModuleHelper::renderModule($modules[0]);
                        ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>


        <div class="container">
        <?php if ($raspisanieOn == 1): ?>
            <div class="raspisanie p100">
                <h2>Расписание </h2>

                <?php if (!empty($raspisanies)): ?>
                    <?php foreach ($raspisanies as $raspisanie): ?>

                        <div class="block">
                            <?php echo ($raspisanie['tab']); ?>
                        </div>

                    <?php endforeach; ?>
                <?php endif; ?>
                <div class="child">
                <a class="button zak">Оставить заявку</a>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($costOn == 1): ?>
            <div class="cost p100">
                <h2>Стоимость </h2>

                <div class="wrap">
                <div class="head_block">
                            <div class="service">
                                <p>Услуга</p>
                            </div>
                            <div class="cost">
                            <p>Стоимость</p>
                            </div>
                        </div>
                <?php if (!empty($costs)): ?>
                    <?php foreach ($costs as $cost): ?>

                        <div class="block">
                        <div class="service">
                        <h3><?php echo htmlspecialchars($cost['head']); ?></h3>
                        </div>
                        <div class="cost ">
                        <p><?php echo htmlspecialchars($cost['text']); ?></p>
                        </div>
                                </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                </div>
                <a class="button zak">Оставить заявку</a>
            </div>
        <?php endif; ?>
        <?php if ($infrastructOn == 1): ?>
            <div class="infrastruct p100">
                <h2>Инфраструктура</h2>
                <h3><? echo $infrastructHead ?></h3>
                <div class="row">


                <?php if (!empty($infrastructs)): ?>
                    <?php foreach ($infrastructs as $infrastruct): ?>
                        <div class="block col-md-3">
                        <a class="img" href="<?php echo htmlspecialchars($infrastruct['photo']); ?>" data-fancybox="">
                            <img src="<?php echo htmlspecialchars($infrastruct['photo']); ?> " alt="<?php echo htmlspecialchars($infrastruct['name']); ?>">
                            </a>
                        <p><?php echo htmlspecialchars($infrastruct['name']); ?>       </p>
                                </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($trenersOn == 1): ?>
        <div class="treners p100">
            <h2>Тренерский состав </h2>


            <div class="team-slider-detstvo">
            <?php if (!empty($treners)): ?>
                <?php foreach ($treners as $trener): ?>
                    <div class="slide">
                        <div class="front">
                        <div class="img">
                        <img src="<?php echo htmlspecialchars($trener['photo']); ?> " alt="<?php echo htmlspecialchars($trener['name']); ?>       ">
                    </div>
                    <p class="name"><?php echo htmlspecialchars($trener['name']); ?>       </p>
                    <p class="anotation"><?php echo htmlspecialchars($trener['anotation']); ?>       </p>
                        </div>

                        <div class="back">
                        <p class="description"><?php echo $trener['description']; ?>       </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Скрипт для активации слайдера (пример с использованием Slick Slider) -->
        <script type="text/javascript">
            jQuery(document).ready(function(){
                jQuery('.team-slider-detstvo').slick({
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
                                arrows: true // Только один слайд
                            }
                        },
                        {
                            breakpoint: 958, // Ширина экрана до 768 пикселей
                            settings: {
                                slidesToShow: 2,
                                arrows: true // Только один слайд
                            }
                        },
                        {
                            breakpoint: 1200, // Ширина экрана до 768 пикселей
                            settings: {
                                arrows: true // Только один слайд
                            }
                        }
                        // Вы можете добавить другие точки останова, если нужно
                    ]
                });
            });
            // Добавляем обработчик событий для всех элементов с классом .img внутри .detstvo .treners .slide .front
            document.querySelectorAll('.detstvo .treners .slide .front .img').forEach(item => {
            item.addEventListener('click', function() {
                // Находим ближайший родительский элемент с классом .slide
                let slideElement = this.closest('.slide');
                // Добавляем класс active к найденному элементу .slide
                if (slideElement) {
                slideElement.classList.add('active');
                }
            });
            });

            // Добавляем обработчик событий для всех элементов с классом .back внутри .detstvo .treners .slide
            document.querySelectorAll('.detstvo .treners .slide .back').forEach(item => {
            item.addEventListener('click', function() {
                // Находим ближайший родительский элемент с классом .slide
                let slideElement = this.closest('.slide');
                // Убираем класс active у найденного элемента .slide
                if (slideElement) {
                slideElement.classList.remove('active');
                }
            });
            });
        </script>





        </div>
        <?php endif; ?>
        <?php if ($faqOn == 1): ?>
            <div class="faq p100">
                <h2>Вопросы и ответы</h2>

                <?php if (!empty($questions)): ?>
                    <?php foreach ($questions as $question): ?>
                        <div class="faq">
                            <h3 class="question"><?php echo htmlspecialchars($question['question']); ?><span class="arrow"></span></h3>
                            <div class="answer">
                                <p><?php echo htmlspecialchars($question['answer']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Находим все элементы вопросов
                        const faqQuestions = document.querySelectorAll('.question');

                        // Для каждого вопроса добавляем обработчик клика
                        faqQuestions.forEach(question => {
                            question.addEventListener('click', function() {
                                // Находим следующий элемент за вопросом, предполагая, что это ответ
                                const answer = this.nextElementSibling;

                                // Переключаем класс visible, который управляет видимостью ответа
                                answer.classList.toggle('visible');

                                // Находим элемент стрелки внутри текущего вопроса и переключаем класс rotate
                                const arrow = this.querySelector('.arrow');
                                arrow.classList.toggle('rotate');
                            });
                        });
                    });
                </script>
            </div>
        <?php endif; ?>
        <?php if ($galleryOn == 1): ?>
            <div class="gallery p100">
                <h2>Фотогалерея</h2>

                <?php if (!empty($galleries)): ?>
                    <?php foreach ($galleries as $gallery): ?>

                        <a class="img" href="<?php echo htmlspecialchars($gallery['img']); ?>" data-fancybox="gallery"><img src="<?php echo htmlspecialchars($gallery['img']); ?>" alt=""></a>


                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
        <?php endif; ?>

        <?php if ($feedbackOn == 1): ?>
            <div class="feedback p100">
                <h2>Отзывы</h2>

                <div class="feedback-slider">
    <?php if (!empty($feedbacks)): ?>
        <?php foreach ($feedbacks as $feedback): ?>
            <div class="block">
                <?php
                    if (!empty($feedback['youtube'])) {
                        // Вставляем iframe с YouTube
                        echo '<div class="video-container">';
                        echo htmlspecialchars_decode($feedback['youtube']);
                        echo '</div>';
                    } elseif (!empty($feedback['img'])) {
                        // Показываем изображение
                        echo '<div class="image">';
                        echo '<img src="' . htmlspecialchars($feedback['img']) . '" alt="">';
                        echo '</div>';
                    }

                    if (!empty($feedback['text'])) {
                        echo '<p>' . htmlspecialchars($feedback['text']) . '</p>';
                    }
                ?>

                <p><?php echo htmlspecialchars($feedback['name']); ?></p>
                <p><?php echo htmlspecialchars($feedback['description']); ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

            <script type="text/javascript">
            jQuery(document).ready(function(){
                jQuery('.feedback-slider').slick({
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
<?php endif; ?>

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
					<a class="lager_modal_exit">Закрыть</a>
				</div>
<!--				<div class="lager_content">-->
<!--                        <p>Мы получили вашу заявку. Скоро вам позвонит администратор.</p>-->
<!--                        <p>Спасибо, что выбираете ДелоСпорт!</p><br/>-->
<!--                </div>-->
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


