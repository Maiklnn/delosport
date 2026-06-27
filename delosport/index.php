<?php
// No direct access.
defined('_JEXEC') or die;
if (!isset($this->params)) {
  $this->params = new \Joomla\Registry\Registry;
}
// Безопасно вызываем setHtml5
if (method_exists($this, 'setHtml5')) {
  $this->setHtml5(true);
}
// Get params
$phone          = $this->params->get('phone');
$email          = $this->params->get('email');
$account        = $this->params->get('mobifitnes');
$vk             = $this->params->get('vk');
$telegram       = $this->params->get('telegram');
$dzen           = $this->params->get('dzen');
$wa             = $this->params->get('wa');
$metric         = $this->params->get('metric');
$as             = $this->params->get('as');
$pm             = $this->params->get('pm');

$app        = JFactory::getApplication();
$menu       = $app->getMenu();
$config         = JFactory::getConfig();
$bootstrap      = @explode(',', $this->params->get('bootstrap'));
$option         = JFactory::getApplication()->input->getCmd('option', '');
$path           = JURI::base(true).'/templates/'.$app->getTemplate().'/';

// Output as HTML5
$this->setHtml5(true);

//Add Stylesheets
JHtml::_('stylesheet', 'bootstrap.min.css', array('version' => 'auto', 'relative' => true));
JHtml::_('stylesheet', 'splide.min.css', array('version' => 'auto', 'relative' => true));
JHtml::_('stylesheet', 'stylesheet.css', array('version' => 'auto', 'relative' => true));
JHtml::_('stylesheet', 'mobile.css', array('version' => 'auto', 'relative' => true));
JHtml::_('stylesheet', 'lager.css', array('version' => 'auto', 'relative' => true));

//Add scripts
JHtml::_('script', 'templates/' . $this->template . '/js/bootstrap.bundle.min.js', array('version' => 'auto'));
JHtml::_('script', 'templates/' . $this->template . '/js/splide.min.js', array('version' => 'auto'));
JHtml::_('script', 'templates/' . $this->template . '/js/images.bundle.min.js', array('version' => 'auto'));

//Убираем все стили для Личного кабинета. ID пункта меню ЛК 158


  if($app->getMenu()->getActive()->id == 158 or  $app->getMenu()->getActive()->id == 188 or  $app->getMenu()->getActive()->id ==  245 ){?>
      <!DOCTYPE html>
      <html>
          <head>
             <!-- Test-->
              <!-- Yandex.Metrika counter -->
<script type="text/javascript" >
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();
   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

   ym(91009578, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true,
        webvisor:true
   });
</script>

<noscript><div><img src="https://mc.yandex.ru/watch/91009578" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->
          <style>
          .button_rz button{
            background:#004382 !important;
        }
            .main_rz .fit-club-name{
              font-size:24px;
              font-weight:bold;
              color:#fff;
            }
            .main_rz .wr-header_rz{
              background-color: #004382 !important;
            }
            .main_rz .slider-date .bx-wrapper .bx-controls-direction a{
            background-color:#004382 !important;
        }
      .main_rz .slider-date .bx-wrapper .bx-prev.disabled{
                background-color:#dedede !important;
            }
            .main_rz .select-choice_rz .selectbox .trigger .arrow,
            .main_rz .select-choice_rz .selectbox .trigger .arrow:after,
            .main_rz .select-choice_rz .selectbox .trigger .arrow:before{
              background-color:#004382 !important;
            }
          a,.menu_rz ul li a:hover{
            color:#004382 !important;
        }
            .menu_rz ul li a{
              color:#333 !important;
            }
          </style>
          <meta name="description" content="ДелоСпорт - Личный кабинет: спортивные тренировки, расписание секций, бронирование залов и кортов" />
            <title>Купить абонемент в спортивный комплекс: онлайн-бронирование зала, аренда корта и расписания секций.</title>

          </head>
          <body><jdoc:include type="component" /></body>
      </html>
      <?
      //Отрубаем все что идет после скрипта
      return;
     }

//Обычная страница
?>

<?php if($app->getMenu()->getActive()->id == 347) { ?>
  <style>
    .date {
      display: none;
    }
    .article_paging {
            display: none;
    }
    .logo {
            margin-bottom: 10px;
    }
    #scrollToTopBtn {
      height: 61px;
    }

  </style>
<?php } ?>




<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="76x76" href="/templates/delosport/img/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/templates/delosport/img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/templates/delosport/img/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="48x48" href="/templates/delosport/img/favicon-48x48.png">
    <link rel="icon" type="image/png" sizes="120x120" href="/templates/delosport/img/favicon-120x120.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css" />
    <meta name="template-path" content="<?php echo JURI::root() . 'templates/' . $this->template; ?>" />
    <link rel="manifest" href="<? echo $path;?>img/site.webmanifest">
    <link rel="mask-icon" href="<? echo $path;?>img/safari-pinned-tab.svg" color="#5bbad5">
    <link href="/templates/delosport/css/fest.css" rel="stylesheet">
    <?php
      $categoryId = JFactory::getApplication()->input->getInt('id');

      $allowedCategories = [18, 19, 20, 21, 22];

      if (in_array($categoryId, $allowedCategories)) {
          $category = JCategories::getInstance('Content')->get($categoryId);

          if ($category && !empty($category->metadesc)) {
              $document = JFactory::getDocument();
              $document->setDescription($category->metadesc);
          }
      }
      ?>

    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="zen-verification" content="oJIHIyzahrL2g5UNoNCnS6NOzQq9A0rB61UMI7KS4zm3bwz2J5MIqskuyN29qf0C" />
    <meta name="yandex-verification" content="3939ee1e2f3178d1" />
    <meta name="yandex-verification" content="5dad06d0856d551b" />
    <meta name="theme-color" content="#ffffff">
    <jdoc:include type="head" />
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300;400;500;600;700&family=Lato:ital,wght@0,400;0,700;0,900;1,400&family=Roboto+Slab:wght@400;600&display=swap" rel="stylesheet">

       <?php
            if(strlen($metric>5)){
                echo $metric;
            }
        ?>
<!-- Подключение CSS для Slick Slider -->
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>


<!-- VK -->
<script type="text/javascript">!function()
{var t=document.createElement("script");
t.type="text/javascript",t.async=!0,t.src='https://vk.com/js/api/openapi.js?169',t.onload=function(){VK.Retargeting.Init("VK-RTRG-1770089-gKnOd"),VK.Retargeting.Hit()},document.head.appendChild(t)}();
</script>
<noscript><img src="https://vk.com/rtrg?p=VK-RTRG-1770089-gKnOd" style="position:fixed; left:-999px;" alt=""/></noscript>
<!-- VK -->


<!-- Чат БОТ далее-->
<!--
<script src="https://bot.jaicp.com/chatwidget/xoLpfbIH:dea408fa841c764e53f2a52e828553588d8e313c/justwidget.js" async></script>
-->
<!-- fasss -->
<script>
(function(){
  const YM_COUNTER_ID = 91009578;
  window.ym_cid = null;

  // Получаем clientID из Метрики
  ym(YM_COUNTER_ID, 'getClientID', function (cid) {
    window.ym_cid = cid || null;
    console.log('[DEBUG] ym_cid получен из Метрики:', window.ym_cid);
  });

  // Патчим Comagic.addOfflineRequest: добавляем ym_cid и отладку
  function patchComagic(){
    if (!window.Comagic || typeof Comagic.addOfflineRequest !== 'function') {
      console.log('[DEBUG] Comagic.addOfflineRequest не найден, пробуем снова...');
      return setTimeout(patchComagic, 200);
    }
    const orig = Comagic.addOfflineRequest;
    if (orig.__patchedYM) return;

    window.Comagic.addOfflineRequest = function(cData){
      console.log('[DEBUG] Исходные данные перед отправкой в Comagic:', cData);

      cData = cData || {};
      if (window.ym_cid) {
        cData.ym_cid = window.ym_cid;
      }

      console.log('[DEBUG] Итоговые данные, отправляемые в Comagic.addOfflineRequest:', cData);

      return orig.call(this, cData);
    };
    window.Comagic.addOfflineRequest.__patchedYM = true;
    console.log('[DEBUG] Патч Comagic.addOfflineRequest установлен');
  }

  patchComagic();
})();
</script>

<!-- calltouch -->
<script>
(function(w,d,n,c){w.CalltouchDataObject=n;w[n]=function(){w[n]["callbacks"].push(arguments)};if(!w[n]["callbacks"]){w[n]["callbacks"]=[]}w[n]["loaded"]=false;if(typeof c!=="object"){c=[c]}w[n]["counters"]=c;for(var i=0;i<c.length;i+=1){p(c[i])}function p(cId){var a=d.getElementsByTagName("script")[0],s=d.createElement("script"),i=function(){a.parentNode.insertBefore(s,a)},m=typeof Array.prototype.find === 'function',n=m?"init-min.js":"init.js";s.async=true;s.src="https://mod.calltouch.ru/"+n+"?id="+cId;if(w.opera=="[object Opera]"){d.addEventListener("DOMContentLoaded",i,false)}else{i()}}})(window,document,"ct","5rvxzi91");
</script>
<!-- calltouch -->
  </head>
  <body>
<?php echo "<!-- PROBE ".date('H:i:s')." -->"; ?>
<script>console.log('TEMPLATE_LOADED');</script>



        <header>
          <div class="topline">
              <div class="container">
                  <a href="tel:<? echo str_replace(' ', '', $phone); ?>" onclick="ym(91009578,'reachGoal','clicktel'); return true;"><? echo $phone; ?></a>
                  <a href="mailto:<? echo $email; ?>" onclick="ym(91009578,'reachGoal','clickmail'); return true;"><? echo $email; ?></a>
                  <a class="account" href="<? echo $account; ?>" onclick="ym(91009578,'reachGoal','vhodlk'); return true;">Личный кабинет</a>
              </div>
          </div>
          <div class="mainline" id="mainline">
              <div class="container">
                  <div class="row">
                      <div class="col-2 d-block d-lg-none">
                          <a class="burger" id="menu_icon"></a>
                      </div>
                      <div class="col-6 col-lg-8 col-xl-0">
                           <a class="logo" href="/"></a>
                      </div>
                      <div class="col-4 d-block d-lg-none">
                           <a class="phone" href="tel:<? echo str_replace(' ', '', $phone); ?>" onclick="ym(91009578,'reachGoal','clicktel'); return true;"></a>
                      </div>
                     <div class="col-4">
                   <div class="social">
                   <a class="vk" target="_blank" href="<? echo $vk; ?>" onclick="ym(91009578,'reachGoal','clickvk'); return true;"></a>
                   <a class="telegram" target="_blank" href="<? echo $telegram; ?>" onclick="ym(91009578,'reachGoal','clicktg'); return true;"></a>
                   <a class="wa" target="_blank" href="<? echo $wa; ?>" onclick="ym(91009578,'reachGoal','clickwa'); return true;"></a>
                   <a class="dzen" target="_blank" href="<? echo $dzen; ?>" onclick="ym(91009578,'reachGoal','clickdzen'); return true;"></a>
                   <a class="pm" target="_blank" href="<? echo $pm; ?>" onclick="ym(91009578,'reachGoal','clickpm'); return true;"></a>
                   <a class="as" target="_blank" href="<? echo $as; ?>" onclick="ym(91009578,'reachGoal','clickas'); return true;"></a>
                   </div>
                     </div>
                      <div class="col-12 col-xl-10">
                         <div class="menu novis" id="menu_pane">
                              <jdoc:include type="modules" name="menu" />
                              <div class="d-block d-lg-none">
                                  <ul><li><a class="account" href="<? echo $account; ?>" onclick="ym(91009578,'reachGoal','vhodlk'); return true;">Личный кабинет</a></li></ul>
                              </div>
                          </div>
                      </div>

                  </div>
              </div>
          </div>
    </header>

    <?php if ($this->countModules('breadcrumbs')) : ?>
    <div id="breadcrumbs" class="container">
    <jdoc:include type="modules" name="breadcrumbs" />
    </div>
    <?php endif; ?>
    <jdoc:include type="modules" name="before_content" />
    <?php
        if ($menu->getActive() != $menu->getDefault()) { ?>
        <jdoc:include type="component" />
        <? }
        ?>
    <jdoc:include type="modules" name="cover" />
    <jdoc:include type="modules" name="position-1" />
    <jdoc:include type="modules" name="position-2" />
    <jdoc:include type="modules" name="position-3" />
    <jdoc:include type="modules" name="position-4" />
    <?php
            $app = JFactory::getApplication();
            $articleId = $app->input->getInt('id'); // Получаем ID текущей статьи
            $excludedArticleIds = [13, 29, 34, 35]; // Массив ID статей, для которых не должна отображаться позиция

            // Проверяем, находится ли ID текущей статьи в массиве исключений
            if (!in_array($articleId, $excludedArticleIds)) {
                // Если текущая статья не в списке исключений, отображаем модули позиции 'position-5'
                echo '<jdoc:include type="modules" name="position-5" />';
            }
            ?>
    <jdoc:include type="modules" name="position-6" />
    <jdoc:include type="modules" name="position-7" />
    <jdoc:include type="modules" name="position-8" />
    <jdoc:include type="modules" name="position-9" />

        <jdoc:include type="modules" name="after_content" />
        <button id="scrollToTopBtn" title="Go to top"><svg version="1.1" id="Слой_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
   viewBox="0 0 20.7 9.6" style="enable-background:new 0 0 20.7 9.6;" xml:space="preserve">
<style type="text/css">
  .st0{fill:#FFFFFF;}
</style>
<polygon class="st0" points="0,9.6 9.7,0 20.7,9.6 13.3,9.6 9.9,6.4 6.8,9.6 "/>
</svg>
</button>
<script>
// Показать кнопку при прокрутке страницы вниз на 20px
window.onscroll = function() {
  scrollFunction();
};

function scrollFunction() {
  const scrollToTopBtn = document.getElementById("scrollToTopBtn");
  if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
    scrollToTopBtn.style.display = "block";
  } else {
    scrollToTopBtn.style.display = "none";
  }
}

// Прокрутка вверх при нажатии на кнопку
document.getElementById('scrollToTopBtn').addEventListener('click', function() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
});

</script>
        <footer>

                    <div class="container">

<div class="row">
<div class="col-12">
<h5>Партнеры «ДелоСпорт»</h5>
</div>

<!--<div class="col-6 col-lg-3 col-xl-3">
<a href="http://moshandball.ru" target="_blank">
<center><img class="mhf" src="/images/mhf.webp" alt="" height="101" /></center>
<center><p>МОСКОВСКАЯ ФЕДЕРАЦИЯ ГАНДБОЛА</p></center></div></a> -->

<div class="col-6 col-lg-3 col-xl-3">
<a href ="https://filirugby.ru" target="_blank">
<center><img class="reg_fili" src="images/logo-regbi-fili.png" alt=""  height="101" /></center>
<center><p>Регбийный Клуб "ФИЛИ"</p></center></div></a>

<div class="col-6 col-lg-3 col-xl-3">
<a href="https://lundapadel.ru" target="_blank">
<center><img class="lunda" src="images/LUNDA_PADEL_Logo_120.png" /></center>
<center><p>Падел-клуб ЛУНДА</p></center></div></a>

<div class="col-6 col-lg-3 col-xl-3">
<a href="https://cskahandball.ru" target="_blank">
<center><img class="lunda" src="images/CSKA-handball-logo-main-Pantone.png" /></center>
<center><p>Гандбольный клуб ЦСКА</p></center></div></a>

  </div>
          <div class="col-12 ">
            <div class="menu_foot " id="menu_foot">
          <jdoc:include type="modules" name="footermenu0" />

            </div>
            </div>
 </div>
 <div class="container">
  <div class="row">
<div class="col-12">
    <p></p>
</div>
  </div>
    <div class="row">
<div class="col-12">
    <p></p>
</div>
	</div>
            </div>

            <div class="container">
                <div class="content">
                    <a class="logo" href="/"></a>
                    <div class="phone"><a href="tel:<? echo str_replace(' ', '', $phone); ?>" onclick="ym(91009578,'reachGoal','clicktel'); return true;"><? echo $phone; ?></a></div>
                    <div class="email"><a href="mailto:<? echo $email; ?>" onclick="ym(91009578,'reachGoal','clickmail'); return true;"><? echo $email; ?></a></div>
                    <div class="social">
                      <a class="vk" target="_blank" href="<? echo $vk; ?>" onclick="ym(91009578,'reachGoal','clickvk'); return true;"></a>
                      <a class="telegram" target="_blank" href="<? echo $telegram; ?>" onclick="ym(91009578,'reachGoal','clicktg'); return true;"></a>
                      <a class="wa" target="_blank" href="<? echo $wa; ?>" onclick="ym(91009578,'reachGoal','clickwa'); return true;"></a>
                      <a class="dzen" target="_blank" href="<? echo $dzen; ?>" onclick="ym(91009578,'reachGoal','clickdzen'); return true;"></a>
                      <a class="pm" target="_blank" href="<? echo $pm; ?>" onclick="ym(91009578,'reachGoal','clickpm'); return true;"></a>
                      <a class="as" target="_blank" href="<? echo $as; ?>" onclick="ym(91009578,'reachGoal','clickas'); return true;"></a>
                    </div>
                </div>
            </div>
                            <div class="map">
                    <figure>
<svg width="1600" height="906" viewBox="0 0 1600 906" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_544_2)">
<mask id="mask0_544_2" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="1600" height="906">
<path d="M1600 0H0V906H1600V0Z" fill="white"/>
</mask>
<g mask="url(#mask0_544_2)">
<path d="M1600 0H0V906H1600V0Z" fill="black"/>
<mask id="mask1_544_2" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="320" y="16" width="1396" height="807">
<path d="M1716 16H320V823H1716V16Z" fill="white"/>
</mask>
<g mask="url(#mask1_544_2)">
<path d="M1716 16H320V823H1716V16Z" fill="black"/>
<path d="M1479.88 62.438C1479.88 56.121 1474.76 51 1468.44 51C1462.12 51 1457 56.121 1457 62.438V62.5083C1457 68.8253 1462.12 73.9464 1468.44 73.9464C1474.76 73.9464 1479.88 68.8253 1479.88 62.5083V62.438Z" fill="#009FE3"/>
<path d="M1469.58 58H1472.49V65.658H1470.62V59.496H1470.59L1469.15 65.658H1467.34L1465.9 59.496H1465.87V65.658H1464V58H1466.99L1468.29 63.557H1468.32L1469.58 58Z" fill="white"/>
<path d="M1512 61H1513.13V66.047H1513.15L1516.39 61H1517.68V67.584H1516.55V62.537H1516.52L1513.29 67.584H1512V61Z" fill="white"/>
<path d="M1508.98 61.6246H1506.46L1506.41 63.2047C1506.39 64.0037 1506.33 64.6717 1506.23 65.2087C1506.13 65.7407 1505.99 66.1697 1505.82 66.4927C1505.65 66.8167 1505.45 67.0466 1505.21 67.1816C1504.96 67.3166 1504.69 67.3846 1504.38 67.3846C1504.26 67.3846 1504.16 67.3657 1504.08 67.3297C1503.99 67.2967 1503.93 67.2617 1503.89 67.2247V66.2286C1504.04 66.2906 1504.19 66.3207 1504.31 66.3207C1504.4 66.3207 1504.48 66.3066 1504.56 66.2776C1504.64 66.2496 1504.71 66.1936 1504.78 66.1116C1504.86 66.0296 1504.92 65.9156 1504.99 65.7676C1505.05 65.6156 1505.1 65.4197 1505.15 65.1777C1505.19 64.9357 1505.23 64.6426 1505.26 64.2986C1505.29 63.9546 1505.32 63.5447 1505.33 63.0687L1505.39 60.6406H1510.11V67.2247H1508.98V61.6246Z" fill="white"/>
<path d="M1497.2 60.6406H1498.33V65.6876H1498.35L1501.59 60.6406H1502.88V67.2247H1501.75V62.1777H1501.72L1498.49 67.2247H1497.2V60.6406Z" fill="white"/>
<path d="M1494.77 62.703C1494.77 62.285 1494.7 61.912 1494.58 61.584C1494.45 61.252 1494.26 60.971 1493.99 60.742C1493.74 60.512 1493.41 60.338 1493 60.219C1492.6 60.096 1492.13 60.035 1491.58 60.035V65.365C1492.13 65.365 1492.6 65.305 1493 65.186C1493.41 65.063 1493.74 64.889 1493.99 64.664C1494.26 64.434 1494.45 64.156 1494.58 63.828C1494.7 63.496 1494.77 63.121 1494.77 62.703ZM1490.37 66.397C1489.69 66.397 1489.08 66.32 1488.54 66.164C1488 66.004 1487.54 65.768 1487.16 65.457C1486.79 65.145 1486.5 64.76 1486.3 64.301C1486.1 63.838 1486 63.305 1486 62.703C1486 62.1 1486.1 61.569 1486.3 61.11C1486.5 60.647 1486.79 60.26 1487.16 59.949C1487.54 59.637 1488 59.403 1488.54 59.248C1489.08 59.088 1489.69 59.008 1490.37 59.008V58H1491.58V59.008C1492.26 59.008 1492.87 59.088 1493.42 59.248C1493.96 59.403 1494.42 59.637 1494.79 59.949C1495.17 60.26 1495.46 60.647 1495.66 61.11C1495.86 61.569 1495.97 62.1 1495.97 62.703C1495.97 63.305 1495.86 63.838 1495.66 64.301C1495.46 64.76 1495.17 65.145 1494.79 65.457C1494.42 65.768 1493.96 66.004 1493.42 66.164C1492.87 66.32 1492.26 66.397 1491.58 66.397V67.406H1490.37V66.397ZM1487.19 62.703C1487.19 63.121 1487.25 63.496 1487.38 63.828C1487.51 64.156 1487.7 64.434 1487.96 64.664C1488.22 64.889 1488.55 65.063 1488.95 65.186C1489.35 65.305 1489.82 65.365 1490.37 65.365V60.035C1489.82 60.035 1489.35 60.096 1488.95 60.219C1488.55 60.338 1488.22 60.512 1487.96 60.742C1487.7 60.971 1487.51 61.252 1487.38 61.584C1487.25 61.912 1487.19 62.285 1487.19 62.703Z" fill="white"/>
<g opacity="0.76">
<mask id="mask2_544_2" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="401" y="16" width="1007" height="766">
<g opacity="0.3">
<path d="M420.5 764L401 781V673C723.149 463.451 827.376 321.3 853 16H869.5V41.5L883 63.5V99.5H1399L1391 198.5C1389.33 211.833 1387.9 241.1 1395.5 251.5C1403.1 261.9 1398.67 272.5 1395.5 276.5C1399.5 286.333 1405.1 306.8 1395.5 310C1385.9 313.2 1399.5 331.667 1407.5 340.5L1337.5 376.5L1172 460.5C1169.67 453.667 1161.6 438.6 1148 433C1134.4 427.4 1125.67 439.333 1123 446L1137.5 477.5L791.5 651.5L767 633.5L727 648L672.5 565.5L659.5 578.5V596L631.5 605.5L621.5 602L607 605.5L580.5 633.5L584 656.5L567.5 673L575.5 694H601L625 745.5L604.5 756.5L567.5 714L550.5 718.5L545.5 728.5L567.5 765.5L539 781.5H484.5C484.5 781.5 484.5 770.5 478 764C451.465 737.466 427 752.5 420.5 764Z" fill="black"/>
</g>
</mask>
<g mask="url(#mask2_544_2)">
<path d="M1085.5 12L1513.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1075.5 12L1503.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1065.5 12L1493.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1055.5 12L1483.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1045.5 12L1473.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1035.5 12L1463.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1025.5 12L1453.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1015.5 12L1443.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1005.5 12L1433.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M995.5 12L1423.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M985.5 12L1413.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M975.5 12L1403.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M965.5 12L1393.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M955.5 12L1383.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M945.5 12L1373.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M935.5 12L1363.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M925.5 12L1353.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M915.5 12L1343.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M905.5 12L1333.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M895.5 12L1323.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M885.5 12L1313.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M875.5 12L1303.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M865.5 12L1293.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M855.5 12L1283.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M845.5 12L1273.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M835.5 12L1263.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M825.5 12L1253.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M815.5 12L1243.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M805.5 12L1233.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M795.5 12L1223.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M785.5 12L1213.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M775.5 12L1203.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M765.5 12L1193.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M755.5 12L1183.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M745.5 12L1173.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M735.5 12L1163.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M725.5 12L1153.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M715.5 12L1143.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M705.5 12L1133.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M695.5 12L1123.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M685.5 12L1113.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M675.5 12L1103.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M665.5 12L1093.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M655.5 12L1083.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M645.5 12L1073.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M635.5 12L1063.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M625.5 12L1053.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M615.5 12L1043.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M605.5 12L1033.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M595.5 12L1023.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M585.5 12L1013.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M575.5 12L1003.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M565.5 12L993.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M555.5 12L983.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M545.5 12L973.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M535.5 12L963.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M525.5 12L953.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M515.5 12L943.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M505.5 12L933.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M495.5 12L923.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M485.5 12L913.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M475.5 12L903.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M465.5 12L893.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M455.5 12L883.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M445.5 12L873.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M435.5 12L863.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M425.5 12L853.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M415.5 12L843.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M405.5 12L833.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M395.5 12L823.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M385.5 12L813.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M375.5 12L803.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M365.5 12L793.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M355.5 12L783.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M-24.5 12L403.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1095.5 12L1523.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1105.5 12L1533.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1115.5 12L1543.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1125.5 12L1553.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1135.5 12L1563.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1145.5 12L1573.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1155.5 12L1583.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1165.5 12L1593.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1175.5 12L1603.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1185.5 12L1613.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1195.5 12L1623.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1205.5 12L1633.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1215.5 12L1643.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1225.5 12L1653.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1235.5 12L1663.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1245.5 12L1673.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1255.5 12L1683.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1265.5 12L1693.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1275.5 12L1703.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1285.5 12L1713.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1295.5 12L1723.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1305.5 12L1733.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1315.5 12L1743.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1325.5 12L1753.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1335.5 12L1763.5 781" stroke="white" stroke-dasharray="5 5"/>
<path d="M1345.5 12L1773.5 781" stroke="white" stroke-dasharray="5 5"/>
</g>
</g>
<g filter="url(#filter0_d_544_2)">
<path d="M1375.26 176.977H1362.67C1360.68 176.977 1359.07 178.587 1359.07 180.574V222.841C1359.07 224.828 1360.68 226.438 1362.67 226.438H1375.26C1377.24 226.438 1378.86 224.828 1378.86 222.841V180.574C1378.86 178.587 1377.24 176.977 1375.26 176.977Z" fill="#009FE3"/>
</g>
<g filter="url(#filter1_d_544_2)">
<path d="M1342.13 270.177L1327.69 277.539C1325.92 278.441 1325.21 280.607 1326.11 282.377L1333.7 297.272C1334.61 299.042 1336.77 299.746 1338.54 298.844L1352.99 291.483C1354.76 290.581 1355.46 288.415 1354.56 286.645L1346.97 271.749C1346.07 269.979 1343.9 269.275 1342.13 270.177Z" fill="#009FE3"/>
</g>
<g filter="url(#filter2_d_544_2)">
<path d="M674.697 577.46L659.196 585.731C658.32 586.199 657.988 587.289 658.456 588.165L680.471 629.423C680.939 630.299 682.029 630.63 682.905 630.163L698.406 621.891C699.282 621.424 699.614 620.334 699.146 619.458L677.131 578.2C676.663 577.324 675.574 576.992 674.697 577.46Z" fill="#009FE3"/>
<path d="M674.484 577.061L658.984 585.332C657.888 585.917 657.474 587.279 658.058 588.374L680.074 629.632C680.658 630.727 682.02 631.141 683.116 630.557L698.616 622.286C699.712 621.701 700.126 620.339 699.542 619.244L677.526 577.986C676.942 576.891 675.58 576.476 674.484 577.061Z" stroke="black" stroke-width="0.899306"/>
</g>
<path d="M1341.89 511.52C1345.37 511.52 1348.19 508.702 1348.19 505.225C1348.19 501.748 1345.37 498.93 1341.89 498.93C1338.41 498.93 1335.59 501.748 1335.59 505.225C1335.59 508.702 1338.41 511.52 1341.89 511.52Z" fill="#EEEEEE"/>
<g filter="url(#filter3_d_544_2)">
<path d="M1368.9 234.638L1345.21 246.711C1343.43 247.613 1342.73 249.779 1343.63 251.549L1351.22 266.444C1352.12 268.214 1354.29 268.918 1356.06 268.016L1379.75 255.944C1381.52 255.042 1382.23 252.876 1381.33 251.106L1373.74 236.21C1372.83 234.44 1370.67 233.736 1368.9 234.638Z" fill="#009FE3"/>
</g>
<path fill-rule="evenodd" clip-rule="evenodd" d="M1072.17 78.0469L1245.91 84.3482H1446.04C1455.6 84.116 1470.68 84.7757 1485.87 87.493C1500.62 90.1308 1517.94 95.1152 1529.63 105.132C1537.32 111.727 1555.4 123.029 1576.09 134.993C1596.34 146.707 1617.85 158.352 1631.44 165.481L1629.75 168.69L1736.51 114.295L1748.76 138.333L924.612 558.256L1069.33 803.75L1045.36 816.134L900.573 570.505L561 738.584L633 874.001H619L549.5 744.264L382.781 827.714L370.532 803.675L1260.69 356.737L1191.78 231.219L1191.37 229.84C1189.9 224.909 1188.66 217.292 1188.95 208.813C1189.24 200.305 1191.1 189.998 1196.72 180.466C1200.93 173.336 1206.51 167.253 1211.07 162.276C1211.96 161.309 1212.81 160.383 1213.6 159.499C1218.84 153.671 1223.07 148.312 1226.01 141.234C1228.13 136.119 1229.26 128.293 1229.56 119.595C1229.67 116.534 1229.67 113.54 1229.61 110.754L1072.02 105.038L810.289 111.323L815.005 84.3525L1072.17 78.0469ZM1256.6 111.327C1256.65 114.237 1256.63 117.342 1256.52 120.533C1256.19 130.101 1254.95 141.872 1250.93 151.567C1246.22 162.924 1239.53 171.01 1233.68 177.525C1232.51 178.822 1231.42 180.025 1230.38 181.158C1225.91 186.068 1222.6 189.693 1219.96 194.171C1217.31 198.669 1216.1 204.174 1215.91 209.733C1215.75 214.427 1216.34 218.498 1216.91 220.933L1284.74 344.483L1604.36 181.629C1591.92 174.927 1576.96 166.664 1562.58 158.347C1542.37 146.659 1522 134.13 1512.07 125.616C1506.13 120.525 1494.9 116.516 1481.12 114.051C1467.87 111.681 1454.54 111.118 1446.55 111.323L1446.38 111.327H1256.6Z" fill="black"/>
<path d="M1575.86 135.378C1595.93 146.982 1617.22 158.518 1630.83 165.666L1629.35 168.477L1628.7 169.728L1629.96 169.086L1736.31 114.896L1748.15 138.133L924.408 557.851L923.982 558.069L924.225 558.48L1068.7 803.565L1045.53 815.535L900.961 570.272L900.749 569.912L900.374 570.098L560.801 738.177L560.386 738.382L560.603 738.791L632.252 873.547H619.269L549.896 744.047L549.69 743.662L549.299 743.858L382.978 827.108L371.138 803.87L1260.89 357.135L1261.31 356.926L1261.08 356.517L1192.19 231.041L1191.8 229.707C1190.34 224.824 1189.11 217.256 1189.4 208.825C1189.68 200.366 1191.54 190.139 1197.11 180.691C1201.29 173.607 1206.83 167.557 1211.41 162.576C1212.29 161.609 1213.14 160.681 1213.94 159.795C1219.18 153.956 1223.46 148.552 1226.42 141.402C1228.58 136.211 1229.71 128.318 1230.01 119.606C1230.12 116.535 1230.12 113.533 1230.06 110.74L1230.05 110.316L1229.62 110.301L1072.04 104.585H1072.03H1072.01L810.827 110.856L815.384 84.7888L1072.17 78.4926L1072.18 78.4922L1245.89 84.7934L1245.9 84.7937H1245.91L1446.04 84.7938L1446.05 84.7935C1455.58 84.5619 1470.63 85.2202 1485.79 87.9314C1500.52 90.5663 1517.75 95.5344 1529.34 105.47C1537.07 112.096 1555.18 123.419 1575.86 135.378ZM1256.6 110.874H1256.14L1256.15 111.331C1256.2 114.234 1256.18 117.331 1256.07 120.514C1255.74 130.067 1254.5 141.772 1250.51 151.391C1245.83 162.676 1239.18 170.717 1233.34 177.22C1232.19 178.505 1231.1 179.697 1230.08 180.822L1230.05 180.852L1230.03 180.875C1225.57 185.765 1222.24 189.42 1219.57 193.939C1216.87 198.52 1215.65 204.105 1215.46 209.713C1215.3 214.451 1215.9 218.561 1216.47 221.03L1216.48 221.091L1216.51 221.145L1284.35 344.695L1284.55 345.078L1284.94 344.88L1604.56 182.026L1605.33 181.637L1604.57 181.23C1592.14 174.529 1577.18 166.268 1562.81 157.954C1542.59 146.261 1522.26 133.753 1512.36 125.271C1506.33 120.097 1495 116.072 1481.2 113.604C1467.92 111.228 1454.56 110.664 1446.54 110.869L1446.38 110.874H1256.6Z" stroke="white" stroke-opacity="0.2" stroke-width="0.899306"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M813.075 140.985C799.383 208.424 775.675 292.374 735.304 351.269C695.211 409.758 613.556 477.884 543.901 530.378C508.716 556.895 475.962 579.881 452.009 596.236C440.027 604.417 300.422 687.038 293.613 691.531C290.208 693.778 269.562 704.509 267.746 705.69C266.838 706.281 266.141 706.732 265.668 707.038C265.431 707.191 265.25 707.307 265.126 707.387L264.946 707.503L264.935 707.51C264.932 707.512 264.929 707.514 255.215 692.377C245.5 677.24 245.5 677.24 245.5 677.24L245.506 677.236L246.149 676.821C246.592 676.535 247.258 676.104 248.134 675.534C249.886 674.395 252.479 672.701 255.814 670.5C262.483 666.099 419.917 574.591 431.724 566.529C455.35 550.397 487.628 527.743 522.251 501.65C592.213 448.925 669.286 383.955 705.634 330.93C741.704 278.31 764.309 200.386 777.822 133.828C784.512 100.875 788.857 71.3225 791.527 50.017C792.861 39.372 793.774 12.8197 794.352 6.94082C794.641 4.00185 794.846 1.73598 794.978 0.219337C795.044 -0.538933 795.091 -1.10977 795.121 -1.48365C795.137 -1.67058 795.148 -1.80826 795.154 -1.8955L795.162 -1.98837L795.163 -2.00614V-2.00781C795.163 -2.00781 795.163 -2.00466 813.097 -0.636812C831.031 0.731038 831.031 0.734637 831.03 0.739048L831.015 0.930387C831.006 1.04802 830.993 1.21646 830.975 1.4345C830.939 1.87057 830.887 2.5051 830.815 3.32852C830.672 4.97526 830.455 7.37804 830.152 10.4602C829.546 16.6236 828.598 43.4956 827.22 54.4902C824.466 76.4638 819.986 106.94 813.075 140.985Z" fill="black" stroke="white" stroke-opacity="0.2" stroke-width="0.899306"/>
<path d="M960.24 663.193L959.76 662.252L961.917 661.153L961.302 659.947C961.192 659.73 961.09 659.543 960.997 659.385C960.909 659.229 960.809 659.109 960.698 659.025C960.587 658.941 960.457 658.896 960.309 658.89C960.163 658.888 959.978 658.933 959.756 659.025L959.15 659.282C959.132 659.287 959.096 659.301 959.043 659.324C958.991 659.346 958.926 659.37 958.85 659.397C958.777 659.421 958.697 659.445 958.611 659.467C958.524 659.49 958.442 659.506 958.366 659.515L957.84 658.483C957.882 658.491 957.924 658.497 957.965 658.502C958.011 658.509 958.068 658.507 958.136 658.498C958.206 658.493 958.291 658.475 958.391 658.445C958.493 658.419 958.619 658.378 958.77 658.322L959.498 658.028C959.692 657.955 959.853 657.903 959.982 657.871C960.113 657.843 960.229 657.836 960.329 657.848C960.435 657.863 960.533 657.901 960.624 657.961C960.718 658.02 960.823 658.101 960.939 658.204C960.853 657.513 961.135 657.002 961.786 656.671C961.948 656.588 962.108 656.532 962.264 656.504C962.424 656.473 962.575 656.463 962.716 656.472C962.859 656.485 962.992 656.511 963.115 656.551C963.243 656.592 963.355 656.642 963.453 656.699C963.574 656.769 963.684 656.859 963.782 656.967C963.883 657.073 963.974 657.185 964.055 657.302C964.138 657.422 964.212 657.542 964.277 657.663C964.343 657.783 964.401 657.894 964.453 657.996L965.687 660.417L960.24 663.193ZM964.384 659.896L963.658 658.472C963.596 658.35 963.54 658.245 963.492 658.159C963.447 658.071 963.404 657.994 963.363 657.93C963.323 657.869 963.281 657.816 963.236 657.77C963.192 657.725 963.14 657.681 963.08 657.639C962.951 657.555 962.805 657.514 962.64 657.517C962.476 657.523 962.32 657.564 962.171 657.64C962.025 657.715 961.912 657.8 961.833 657.896C961.757 657.99 961.705 658.089 961.677 658.193C961.651 658.3 961.641 658.408 961.649 658.515C961.662 658.624 961.683 658.728 961.713 658.828C961.747 658.93 961.786 659.026 961.827 659.116C961.869 659.206 961.906 659.283 961.939 659.348L962.664 660.772L964.384 659.896Z" fill="white"/>
<path d="M958.837 651.012C959.174 650.853 959.486 650.774 959.772 650.773C960.061 650.771 960.327 650.833 960.57 650.957C960.813 651.081 961.033 651.26 961.23 651.497C961.433 651.736 961.615 652.014 961.778 652.333C961.912 652.597 962.016 652.868 962.088 653.144C962.161 653.422 962.186 653.689 962.163 653.945C962.142 654.198 962.065 654.431 961.931 654.645C961.801 654.86 961.599 655.039 961.324 655.179L958.156 656.793C958.068 656.838 958.003 656.901 957.963 656.981C957.926 657.06 957.935 657.152 957.988 657.257C958.012 657.304 958.041 657.351 958.074 657.398C958.11 657.444 958.147 657.492 958.184 657.541L957.538 657.869C957.478 657.802 957.42 657.734 957.363 657.665C957.308 657.599 957.254 657.513 957.2 657.408C957.118 657.246 957.059 657.098 957.026 656.965C956.994 656.836 956.988 656.716 957.008 656.603C957.033 656.492 957.083 656.39 957.159 656.296C957.238 656.2 957.347 656.108 957.486 656.02C957.302 655.969 957.123 655.906 956.949 655.833C956.778 655.757 956.611 655.661 956.448 655.543C956.289 655.423 956.138 655.275 955.993 655.101C955.846 654.928 955.709 654.718 955.583 654.471C955.475 654.261 955.405 654.038 955.371 653.804C955.338 653.572 955.348 653.344 955.399 653.118C955.451 652.894 955.55 652.686 955.695 652.493C955.843 652.297 956.046 652.133 956.304 652.002C956.586 651.858 956.852 651.783 957.104 651.775C957.359 651.764 957.594 651.801 957.807 651.884C958.024 651.966 958.22 652.085 958.394 652.244C958.569 652.402 958.72 652.578 958.848 652.77L959.816 654.205C959.907 654.342 960.021 654.427 960.157 654.46C960.299 654.495 960.477 654.457 960.69 654.348C961.019 654.18 961.199 653.953 961.231 653.663C961.268 653.375 961.184 653.03 960.978 652.626C960.768 652.212 960.522 651.949 960.242 651.835C959.966 651.72 959.646 651.736 959.283 651.887L958.837 651.012ZM959.515 654.921C959.423 654.874 959.329 654.805 959.235 654.712C959.146 654.621 959.056 654.515 958.965 654.395C958.874 654.275 958.78 654.146 958.683 654.007C958.59 653.866 958.496 653.726 958.399 653.588C958.289 653.43 958.176 653.29 958.059 653.171C957.943 653.051 957.822 652.956 957.697 652.887C957.572 652.819 957.444 652.781 957.313 652.775C957.186 652.768 957.054 652.8 956.918 652.869C956.762 652.948 956.637 653.042 956.543 653.15C956.45 653.261 956.384 653.38 956.346 653.506C956.31 653.636 956.302 653.772 956.324 653.915C956.345 654.058 956.393 654.202 956.467 654.348C956.514 654.439 956.578 654.539 956.659 654.648C956.743 654.754 956.839 654.859 956.947 654.962C957.055 655.065 957.173 655.159 957.301 655.243C957.435 655.328 957.575 655.394 957.722 655.439C957.868 655.483 958.019 655.503 958.174 655.496C958.329 655.49 958.484 655.447 958.64 655.368L959.515 654.921Z" fill="white"/>
<path d="M957.567 644.484L958.044 645.42L955.41 646.762L959.446 648.171L960.071 649.397L956.361 648.065L954.644 652.214L954.03 651.008L955.419 647.623L954.494 647.229L952.597 648.195L952.12 647.26L957.567 644.484Z" fill="white"/>
<path d="M953.566 645.358C953.426 645.412 953.269 645.458 953.092 645.497C952.917 645.539 952.732 645.562 952.538 645.567C952.348 645.57 952.151 645.549 951.948 645.503C951.747 645.46 951.547 645.383 951.349 645.27C951.156 645.159 950.969 645.007 950.789 644.812C950.605 644.62 950.439 644.377 950.291 644.086C950.209 643.926 950.144 643.748 950.095 643.551C950.043 643.356 950.019 643.15 950.024 642.934C950.031 642.721 950.067 642.502 950.131 642.277C950.201 642.053 950.314 641.83 950.468 641.605C950.625 641.385 950.827 641.169 951.074 640.958C951.324 640.745 951.632 640.545 951.998 640.358C952.449 640.128 952.887 639.986 953.313 639.932C953.741 639.876 954.135 639.891 954.495 639.977C954.856 640.066 955.178 640.218 955.458 640.434C955.741 640.653 955.962 640.92 956.123 641.236C956.268 641.521 956.366 641.787 956.415 642.035C956.466 642.287 956.483 642.52 956.464 642.734C956.445 642.949 956.396 643.147 956.318 643.328C956.242 643.507 956.147 643.669 956.033 643.812C955.923 643.958 955.801 644.087 955.666 644.198C955.532 644.313 955.398 644.411 955.264 644.492L954.819 643.617C955.164 643.382 955.388 643.105 955.491 642.788C955.596 642.474 955.553 642.129 955.361 641.752C955.23 641.494 955.062 641.296 954.859 641.156C954.657 641.02 954.428 640.935 954.173 640.903C953.922 640.873 953.647 640.894 953.346 640.966C953.05 641.04 952.743 641.158 952.424 641.32C952.065 641.503 951.772 641.695 951.545 641.896C951.322 642.095 951.158 642.301 951.052 642.512C950.95 642.723 950.904 642.938 950.914 643.159C950.93 643.382 950.996 643.609 951.113 643.84C951.196 644.002 951.304 644.142 951.436 644.258C951.571 644.373 951.724 644.46 951.895 644.518C952.069 644.574 952.26 644.601 952.467 644.598C952.675 644.594 952.892 644.556 953.12 644.483L953.566 645.358Z" fill="white"/>
<path d="M951.959 633.477L952.436 634.413L950.239 635.533L951.534 638.076L953.732 636.956L954.211 637.897L948.764 640.673L948.284 639.732L950.721 638.49L949.425 635.947L946.988 637.189L946.512 636.253L951.959 633.477Z" fill="white"/>
<path d="M948.859 627.391L949.336 628.326L945.16 630.454L945.171 630.475L950.71 631.022L951.257 632.095L945.809 634.871L945.33 633.93L949.506 631.802L949.495 631.782L943.959 631.239L943.412 630.166L948.859 627.391Z" fill="white"/>
<path d="M946.512 617.766L947.243 619.2L942.029 624.522L942.039 624.542L949.409 623.453L950.14 624.887L942.663 628.697L942.186 627.761L948.478 624.555L948.468 624.534L941.103 625.635L940.595 624.638L945.814 619.326L945.803 619.306L939.512 622.512L939.035 621.576L946.512 617.766Z" fill="white"/>
<path d="M937.249 615.328L937.791 616.391L936.682 616.956L936.14 615.893L937.249 615.328Z" fill="white"/>
<path d="M939.491 611.015L938.428 608.93L937.1 609.555C936.429 609.872 935.85 610.103 935.365 610.248C934.882 610.391 934.471 610.46 934.13 610.454C933.792 610.451 933.515 610.378 933.302 610.235C933.088 610.092 932.915 609.892 932.784 609.634C932.736 609.539 932.708 609.448 932.703 609.362C932.695 609.28 932.697 609.213 932.709 609.16L933.533 608.74C933.549 608.898 933.584 609.028 933.635 609.13C933.672 609.201 933.718 609.263 933.775 609.315C933.833 609.371 933.911 609.41 934.008 609.433C934.107 609.46 934.23 609.467 934.378 609.456C934.53 609.443 934.715 609.404 934.934 609.34C935.155 609.278 935.413 609.187 935.71 609.066C936.009 608.948 936.358 608.793 936.756 608.603L938.789 607.625L940.782 611.537L935.334 614.312L934.857 613.376L939.491 611.015Z" fill="white"/>
<path d="M935.492 601.156L936.016 602.183L932.319 605.893L932.329 605.913L937.503 605.103L938.027 606.13L931.301 606.937C930.962 606.977 930.666 607.006 930.41 607.025C930.155 607.044 929.933 607.049 929.744 607.038C929.552 607.029 929.387 607.004 929.251 606.963C929.116 606.925 928.996 606.866 928.892 606.787C928.786 606.713 928.692 606.615 928.609 606.495C928.525 606.38 928.44 606.239 928.356 606.073C928.287 605.938 928.239 605.827 928.213 605.743C928.185 605.663 928.165 605.59 928.152 605.523L928.997 605.093C929.007 605.165 929.028 605.255 929.057 605.363C929.087 605.472 929.13 605.581 929.185 605.689C929.273 605.862 929.386 605.98 929.525 606.041C929.661 606.109 929.821 606.132 930.003 606.112L930.926 606.026L935.492 601.156Z" fill="white"/>
<path d="M1157.44 430.191L1156.49 430.662L1155.41 428.496L1154.2 429.099C1153.98 429.208 1153.8 429.308 1153.64 429.4C1153.48 429.487 1153.36 429.585 1153.27 429.696C1153.19 429.806 1153.14 429.935 1153.14 430.084C1153.13 430.23 1153.18 430.415 1153.27 430.638L1153.52 431.246C1153.52 431.264 1153.54 431.3 1153.56 431.353C1153.58 431.406 1153.6 431.47 1153.63 431.547C1153.65 431.62 1153.68 431.7 1153.7 431.787C1153.72 431.874 1153.74 431.955 1153.74 432.032L1152.71 432.549C1152.72 432.507 1152.72 432.465 1152.73 432.424C1152.73 432.378 1152.73 432.321 1152.72 432.253C1152.72 432.183 1152.7 432.098 1152.67 431.998C1152.65 431.896 1152.61 431.769 1152.55 431.617L1152.27 430.887C1152.2 430.693 1152.14 430.531 1152.11 430.401C1152.09 430.27 1152.08 430.155 1152.09 430.054C1152.11 429.949 1152.15 429.851 1152.21 429.761C1152.27 429.667 1152.35 429.563 1152.45 429.447C1151.76 429.528 1151.26 429.241 1150.93 428.588C1150.85 428.424 1150.79 428.264 1150.77 428.107C1150.74 427.947 1150.73 427.797 1150.74 427.656C1150.75 427.513 1150.78 427.38 1150.82 427.257C1150.86 427.13 1150.91 427.017 1150.97 426.921C1151.04 426.8 1151.13 426.691 1151.24 426.594C1151.35 426.494 1151.46 426.404 1151.58 426.324C1151.7 426.242 1151.82 426.169 1151.94 426.105C1152.06 426.04 1152.18 425.982 1152.28 425.932L1154.71 424.719L1157.44 430.191ZM1154.18 426.018L1152.75 426.731C1152.62 426.792 1152.52 426.847 1152.43 426.894C1152.34 426.938 1152.27 426.981 1152.2 427.022C1152.14 427.061 1152.09 427.102 1152.04 427.146C1152 427.191 1151.95 427.242 1151.91 427.302C1151.82 427.43 1151.78 427.576 1151.78 427.741C1151.79 427.904 1151.83 428.061 1151.9 428.211C1151.98 428.357 1152.06 428.471 1152.15 428.551C1152.25 428.627 1152.35 428.68 1152.45 428.709C1152.56 428.737 1152.66 428.747 1152.77 428.74C1152.88 428.728 1152.99 428.708 1153.09 428.679C1153.19 428.645 1153.28 428.608 1153.37 428.567C1153.47 428.527 1153.54 428.49 1153.61 428.458L1155.04 427.745L1154.18 426.018Z" fill="white"/>
<path d="M1145.24 431.482C1145.09 431.143 1145.01 430.83 1145.01 430.545C1145.01 430.255 1145.08 429.99 1145.2 429.748C1145.33 429.507 1145.51 429.288 1145.75 429.093C1145.99 428.892 1146.27 428.712 1146.59 428.552C1146.86 428.42 1147.13 428.319 1147.4 428.25C1147.68 428.178 1147.95 428.156 1148.2 428.182C1148.46 428.204 1148.69 428.283 1148.9 428.42C1149.12 428.551 1149.29 428.755 1149.43 429.031L1151.02 432.213C1151.06 432.302 1151.12 432.367 1151.2 432.408C1151.28 432.445 1151.37 432.437 1151.48 432.385C1151.53 432.361 1151.57 432.333 1151.62 432.301C1151.67 432.265 1151.72 432.229 1151.77 432.191L1152.09 432.84C1152.02 432.899 1151.95 432.957 1151.88 433.013C1151.82 433.068 1151.73 433.121 1151.62 433.174C1151.46 433.255 1151.31 433.312 1151.18 433.344C1151.05 433.375 1150.93 433.38 1150.82 433.359C1150.71 433.334 1150.6 433.282 1150.51 433.206C1150.42 433.126 1150.32 433.016 1150.24 432.876C1150.18 433.06 1150.12 433.239 1150.05 433.412C1149.97 433.582 1149.87 433.748 1149.75 433.91C1149.63 434.068 1149.48 434.218 1149.31 434.361C1149.13 434.507 1148.92 434.642 1148.67 434.766C1148.46 434.871 1148.24 434.94 1148 434.972C1147.77 435.002 1147.54 434.991 1147.32 434.938C1147.09 434.883 1146.89 434.783 1146.69 434.636C1146.5 434.486 1146.34 434.282 1146.21 434.023C1146.07 433.74 1146 433.473 1145.99 433.221C1145.98 432.966 1146.02 432.732 1146.11 432.519C1146.19 432.303 1146.31 432.108 1146.47 431.935C1146.63 431.762 1146.81 431.612 1147 431.486L1148.44 430.531C1148.58 430.44 1148.67 430.327 1148.7 430.191C1148.74 430.05 1148.7 429.872 1148.59 429.658C1148.43 429.327 1148.2 429.145 1147.91 429.111C1147.63 429.071 1147.28 429.152 1146.87 429.354C1146.46 429.562 1146.19 429.805 1146.08 430.084C1145.96 430.359 1145.97 430.679 1146.12 431.044L1145.24 431.482ZM1149.16 430.838C1149.11 430.93 1149.04 431.022 1148.95 431.116C1148.85 431.204 1148.75 431.293 1148.63 431.383C1148.51 431.473 1148.37 431.566 1148.24 431.661C1148.09 431.753 1147.95 431.846 1147.81 431.942C1147.66 432.05 1147.52 432.162 1147.39 432.278C1147.27 432.394 1147.18 432.514 1147.11 432.638C1147.04 432.762 1147 432.889 1146.99 433.021C1146.98 433.148 1147.01 433.28 1147.08 433.416C1147.16 433.573 1147.25 433.699 1147.36 433.794C1147.47 433.888 1147.59 433.955 1147.71 433.994C1147.84 434.032 1147.98 434.04 1148.12 434.02C1148.27 434 1148.41 433.953 1148.56 433.88C1148.65 433.834 1148.75 433.771 1148.86 433.692C1148.97 433.608 1149.07 433.513 1149.18 433.406C1149.28 433.299 1149.37 433.182 1149.46 433.054C1149.55 432.921 1149.61 432.782 1149.66 432.636C1149.7 432.489 1149.73 432.339 1149.72 432.184C1149.72 432.029 1149.67 431.873 1149.6 431.716L1149.16 430.838Z" fill="white"/>
<path d="M1138.7 432.694L1139.64 432.226L1140.96 434.872L1142.41 430.848L1143.64 430.234L1142.27 433.931L1146.41 435.685L1145.2 436.289L1141.82 434.87L1141.42 435.792L1142.37 437.697L1141.43 438.166L1138.7 432.694Z" fill="white"/>
<path d="M1139.54 436.703C1139.59 436.843 1139.64 437.001 1139.68 437.178C1139.72 437.354 1139.74 437.538 1139.74 437.732C1139.74 437.923 1139.72 438.12 1139.67 438.322C1139.63 438.523 1139.55 438.722 1139.43 438.919C1139.32 439.111 1139.17 439.297 1138.97 439.475C1138.78 439.657 1138.53 439.821 1138.24 439.967C1138.08 440.047 1137.9 440.11 1137.7 440.158C1137.51 440.209 1137.3 440.231 1137.09 440.224C1136.87 440.215 1136.66 440.177 1136.43 440.11C1136.21 440.039 1135.99 439.924 1135.76 439.768C1135.54 439.609 1135.33 439.405 1135.12 439.157C1134.91 438.905 1134.71 438.595 1134.53 438.227C1134.3 437.774 1134.16 437.335 1134.11 436.909C1134.06 436.48 1134.08 436.086 1134.17 435.727C1134.26 435.366 1134.42 435.047 1134.63 434.768C1134.86 434.487 1135.13 434.268 1135.44 434.11C1135.73 433.967 1136 433.872 1136.24 433.825C1136.5 433.776 1136.73 433.762 1136.94 433.782C1137.16 433.803 1137.36 433.853 1137.54 433.934C1137.71 434.01 1137.87 434.107 1138.02 434.223C1138.16 434.333 1138.29 434.457 1138.4 434.593C1138.51 434.728 1138.61 434.862 1138.69 434.997L1137.81 435.435C1137.58 435.088 1137.3 434.861 1136.99 434.755C1136.68 434.647 1136.33 434.688 1135.95 434.876C1135.69 435.005 1135.49 435.171 1135.35 435.374C1135.21 435.574 1135.13 435.802 1135.09 436.057C1135.06 436.308 1135.08 436.583 1135.15 436.885C1135.22 437.181 1135.33 437.489 1135.49 437.809C1135.67 438.17 1135.86 438.465 1136.06 438.693C1136.26 438.918 1136.46 439.084 1136.67 439.192C1136.88 439.296 1137.1 439.344 1137.32 439.335C1137.54 439.322 1137.77 439.258 1138 439.142C1138.17 439.061 1138.31 438.954 1138.42 438.823C1138.54 438.689 1138.63 438.537 1138.69 438.367C1138.75 438.193 1138.77 438.003 1138.77 437.795C1138.77 437.587 1138.73 437.37 1138.66 437.141L1139.54 436.703Z" fill="white"/>
<path d="M1127.74 438.162L1130.07 437C1130.74 436.667 1131.3 436.543 1131.75 436.627C1132.21 436.709 1132.56 436.987 1132.79 437.46C1132.92 437.712 1132.96 437.956 1132.93 438.19C1132.89 438.425 1132.81 438.659 1132.67 438.892C1133.02 438.857 1133.32 438.899 1133.6 439.018C1133.87 439.138 1134.08 439.359 1134.25 439.683C1134.37 439.938 1134.45 440.189 1134.46 440.436C1134.48 440.683 1134.44 440.921 1134.33 441.151C1134.23 441.381 1134.06 441.602 1133.83 441.814C1133.61 442.021 1133.31 442.216 1132.95 442.398L1130.47 443.633L1127.74 438.162ZM1131.03 442.413L1132.46 441.7C1132.71 441.576 1132.91 441.455 1133.05 441.336C1133.2 441.212 1133.3 441.088 1133.37 440.963C1133.43 440.839 1133.45 440.714 1133.44 440.588C1133.43 440.462 1133.39 440.333 1133.32 440.2C1133.26 440.067 1133.18 439.958 1133.08 439.873C1132.99 439.784 1132.87 439.729 1132.74 439.707C1132.6 439.681 1132.44 439.691 1132.26 439.737C1132.07 439.777 1131.86 439.86 1131.61 439.984L1130.18 440.697L1131.03 442.413ZM1129.83 440.007L1131.25 439.299C1131.57 439.141 1131.79 438.953 1131.91 438.736C1132.03 438.518 1132.03 438.276 1131.89 438.011C1131.82 437.861 1131.73 437.749 1131.63 437.676C1131.53 437.599 1131.42 437.551 1131.3 437.533C1131.19 437.514 1131.07 437.519 1130.95 437.55C1130.83 437.575 1130.71 437.616 1130.6 437.672L1129.05 438.444L1129.83 440.007Z" fill="white"/>
<path d="M1120 443.044L1117.91 444.088L1118.52 445.421C1118.83 446.096 1119.06 446.676 1119.2 447.163C1119.34 447.647 1119.4 448.059 1119.39 448.399C1119.39 448.738 1119.31 449.013 1119.17 449.226C1119.02 449.439 1118.82 449.609 1118.56 449.738C1118.46 449.786 1118.37 449.812 1118.29 449.817C1118.21 449.824 1118.14 449.821 1118.09 449.809L1117.67 448.982C1117.83 448.967 1117.96 448.934 1118.06 448.883C1118.13 448.847 1118.2 448.801 1118.25 448.745C1118.31 448.687 1118.35 448.61 1118.37 448.513C1118.4 448.414 1118.41 448.291 1118.4 448.143C1118.38 447.991 1118.35 447.806 1118.28 447.586C1118.23 447.365 1118.14 447.105 1118.02 446.807C1117.9 446.507 1117.75 446.157 1117.56 445.757L1116.6 443.716L1120.53 441.758L1123.26 447.229L1122.32 447.698L1120 443.044Z" fill="white"/>
<path d="M1109.8 447.106L1110.74 446.637L1112.83 450.831L1112.85 450.821L1113.45 445.287L1114.52 444.75L1117.25 450.221L1116.31 450.692L1114.22 446.498L1114.2 446.508L1113.6 452.04L1112.53 452.577L1109.8 447.106Z" fill="white"/>
<path d="M1108.64 449.831C1108.46 449.483 1108.26 449.2 1108.02 448.98C1107.77 448.757 1107.49 448.604 1107.18 448.522C1106.87 448.438 1106.52 448.43 1106.14 448.498C1105.76 448.562 1105.34 448.707 1104.89 448.933L1107.09 453.362C1107.55 453.136 1107.92 452.891 1108.2 452.626C1108.48 452.357 1108.68 452.075 1108.81 451.781C1108.93 451.482 1108.98 451.17 1108.94 450.844C1108.91 450.516 1108.81 450.178 1108.64 449.831ZM1106.52 454.722C1105.95 455.004 1105.41 455.192 1104.9 455.287C1104.38 455.378 1103.9 455.373 1103.46 455.27C1103.02 455.167 1102.62 454.967 1102.26 454.669C1101.9 454.367 1101.6 453.966 1101.35 453.465C1101.1 452.965 1100.96 452.482 1100.94 452.017C1100.91 451.549 1100.99 451.108 1101.18 450.693C1101.36 450.278 1101.65 449.893 1102.03 449.54C1102.41 449.183 1102.89 448.863 1103.45 448.581L1103.04 447.744L1104.04 447.242L1104.46 448.08C1105.03 447.798 1105.57 447.611 1106.08 447.52C1106.6 447.425 1107.07 447.429 1107.52 447.532C1107.96 447.634 1108.36 447.836 1108.72 448.138C1109.08 448.435 1109.38 448.833 1109.63 449.334C1109.88 449.835 1110.02 450.32 1110.04 450.79C1110.06 451.254 1109.98 451.694 1109.8 452.109C1109.61 452.524 1109.33 452.91 1108.95 453.267C1108.56 453.621 1108.09 453.938 1107.52 454.22L1107.94 455.058L1106.93 455.56L1106.52 454.722ZM1102.34 452.971C1102.51 453.319 1102.72 453.604 1102.96 453.827C1103.2 454.047 1103.48 454.199 1103.79 454.282C1104.1 454.361 1104.45 454.369 1104.83 454.307C1105.21 454.239 1105.63 454.091 1106.09 453.864L1103.88 449.435C1103.42 449.662 1103.05 449.91 1102.77 450.179C1102.49 450.442 1102.29 450.724 1102.16 451.023C1102.04 451.321 1102 451.634 1102.03 451.962C1102.06 452.288 1102.16 452.624 1102.34 452.971Z" fill="white"/>
<path d="M1099.27 459.19L1098.33 459.661L1097.25 457.495L1096.03 458.099C1095.82 458.207 1095.63 458.308 1095.47 458.399C1095.31 458.486 1095.19 458.585 1095.11 458.695C1095.02 458.806 1094.98 458.935 1094.97 459.083C1094.97 459.229 1095.01 459.414 1095.1 459.637L1095.35 460.245C1095.36 460.264 1095.37 460.299 1095.39 460.352C1095.41 460.405 1095.44 460.47 1095.46 460.546C1095.49 460.62 1095.51 460.7 1095.53 460.786C1095.55 460.873 1095.57 460.955 1095.58 461.032L1094.54 461.549C1094.55 461.506 1094.55 461.464 1094.56 461.424C1094.57 461.378 1094.57 461.321 1094.56 461.252C1094.55 461.183 1094.54 461.098 1094.51 460.997C1094.48 460.895 1094.44 460.768 1094.39 460.617L1094.1 459.886C1094.03 459.692 1093.98 459.53 1093.95 459.401C1093.92 459.27 1093.91 459.154 1093.93 459.054C1093.94 458.948 1093.98 458.85 1094.04 458.76C1094.1 458.667 1094.18 458.562 1094.29 458.447C1093.6 458.527 1093.09 458.241 1092.76 457.587C1092.68 457.424 1092.63 457.263 1092.6 457.107C1092.57 456.947 1092.56 456.796 1092.57 456.655C1092.59 456.512 1092.61 456.379 1092.65 456.257C1092.7 456.129 1092.75 456.017 1092.8 455.92C1092.88 455.799 1092.97 455.69 1093.08 455.594C1093.18 455.493 1093.3 455.403 1093.41 455.323C1093.53 455.242 1093.65 455.169 1093.78 455.104C1093.9 455.04 1094.01 454.982 1094.11 454.931L1096.54 453.719L1099.27 459.19ZM1096.01 455.017L1094.58 455.731C1094.46 455.792 1094.35 455.846 1094.27 455.894C1094.18 455.938 1094.1 455.98 1094.04 456.021C1093.97 456.06 1093.92 456.102 1093.87 456.146C1093.83 456.19 1093.78 456.242 1093.74 456.301C1093.66 456.429 1093.61 456.575 1093.62 456.74C1093.62 456.904 1093.66 457.06 1093.74 457.21C1093.81 457.357 1093.89 457.47 1093.99 457.55C1094.08 457.627 1094.18 457.68 1094.28 457.709C1094.39 457.736 1094.5 457.746 1094.61 457.74C1094.71 457.728 1094.82 457.708 1094.92 457.679C1095.02 457.645 1095.12 457.608 1095.21 457.567C1095.3 457.526 1095.38 457.49 1095.44 457.457L1096.87 456.744L1096.01 455.017Z" fill="white"/>
<path d="M1087.08 460.482C1086.92 460.143 1086.84 459.831 1086.84 459.545C1086.84 459.256 1086.91 458.99 1087.03 458.749C1087.16 458.507 1087.34 458.289 1087.58 458.093C1087.82 457.893 1088.1 457.713 1088.42 457.553C1088.69 457.42 1088.96 457.32 1089.23 457.25C1089.51 457.179 1089.78 457.156 1090.04 457.182C1090.29 457.204 1090.52 457.284 1090.73 457.42C1090.95 457.552 1091.12 457.755 1091.26 458.031L1092.85 461.214C1092.89 461.302 1092.96 461.367 1093.04 461.408C1093.11 461.446 1093.21 461.438 1093.31 461.385C1093.36 461.362 1093.41 461.334 1093.45 461.301C1093.5 461.266 1093.55 461.229 1093.6 461.192L1093.92 461.84C1093.85 461.9 1093.78 461.958 1093.71 462.014C1093.65 462.068 1093.56 462.122 1093.46 462.174C1093.29 462.256 1093.14 462.313 1093.01 462.345C1092.88 462.375 1092.76 462.38 1092.65 462.36C1092.54 462.334 1092.44 462.283 1092.34 462.206C1092.25 462.126 1092.16 462.016 1092.07 461.877C1092.02 462.06 1091.95 462.239 1091.88 462.413C1091.8 462.583 1091.7 462.748 1091.58 462.91C1091.46 463.068 1091.31 463.219 1091.14 463.361C1090.97 463.508 1090.75 463.643 1090.51 463.767C1090.29 463.872 1090.07 463.941 1089.84 463.973C1089.6 464.003 1089.38 463.992 1089.15 463.939C1088.93 463.884 1088.72 463.783 1088.53 463.637C1088.33 463.487 1088.17 463.282 1088.04 463.023C1087.9 462.741 1087.83 462.473 1087.82 462.222C1087.81 461.966 1087.85 461.732 1087.94 461.52C1088.02 461.304 1088.14 461.109 1088.3 460.935C1088.46 460.762 1088.64 460.612 1088.83 460.487L1090.28 459.531C1090.41 459.441 1090.5 459.328 1090.53 459.192C1090.57 459.051 1090.53 458.873 1090.43 458.658C1090.26 458.328 1090.04 458.145 1089.75 458.111C1089.46 458.072 1089.11 458.153 1088.71 458.355C1088.29 458.562 1088.03 458.805 1087.91 459.084C1087.79 459.36 1087.81 459.68 1087.95 460.044L1087.08 460.482ZM1090.99 459.838C1090.94 459.93 1090.87 460.023 1090.78 460.116C1090.69 460.205 1090.58 460.294 1090.46 460.384C1090.34 460.474 1090.21 460.567 1090.07 460.662C1089.93 460.753 1089.79 460.847 1089.65 460.942C1089.49 461.051 1089.35 461.163 1089.23 461.279C1089.11 461.394 1089.01 461.514 1088.94 461.638C1088.87 461.762 1088.83 461.89 1088.82 462.021C1088.82 462.149 1088.85 462.281 1088.91 462.417C1088.99 462.573 1089.08 462.7 1089.19 462.795C1089.3 462.889 1089.42 462.955 1089.55 462.994C1089.68 463.032 1089.81 463.041 1089.95 463.02C1090.1 463 1090.24 462.954 1090.39 462.881C1090.48 462.835 1090.58 462.772 1090.69 462.692C1090.8 462.609 1090.9 462.514 1091.01 462.406C1091.11 462.299 1091.21 462.182 1091.29 462.054C1091.38 461.922 1091.44 461.782 1091.49 461.636C1091.54 461.49 1091.56 461.339 1091.55 461.184C1091.55 461.029 1091.51 460.874 1091.43 460.717L1090.99 459.838Z" fill="white"/>
<path d="M1078.12 462.901L1079.07 462.432L1081.39 467.086L1083.36 466.103L1081.04 461.449L1081.98 460.98L1084.3 465.634L1086.26 464.654L1083.94 460L1084.88 459.531L1087.61 465.003L1080.85 468.372L1078.12 462.901Z" fill="white"/>
<path d="M1072.89 465.507L1073.83 465.039L1074.86 467.097L1076.38 466.341C1076.68 466.192 1076.96 466.099 1077.24 466.064C1077.51 466.025 1077.77 466.04 1078.01 466.108C1078.25 466.173 1078.46 466.29 1078.65 466.458C1078.84 466.622 1079 466.835 1079.13 467.097C1079.27 467.363 1079.34 467.623 1079.36 467.879C1079.38 468.129 1079.34 468.37 1079.25 468.601C1079.16 468.829 1079.02 469.041 1078.82 469.236C1078.63 469.432 1078.38 469.604 1078.08 469.754L1075.62 470.979L1072.89 465.507ZM1076.19 469.759L1077.52 469.094C1077.68 469.013 1077.83 468.92 1077.95 468.817C1078.08 468.711 1078.17 468.596 1078.24 468.47C1078.3 468.34 1078.33 468.202 1078.33 468.054C1078.33 467.902 1078.28 467.74 1078.19 467.566C1078.11 467.396 1078.01 467.266 1077.89 467.177C1077.77 467.087 1077.64 467.032 1077.49 467.011C1077.35 466.985 1077.19 466.994 1077.02 467.036C1076.85 467.073 1076.67 467.139 1076.48 467.232L1075.24 467.854L1076.19 469.759Z" fill="white"/>
<path d="M1070.98 467.481L1068.88 468.525L1069.5 469.858C1069.81 470.533 1070.03 471.113 1070.17 471.6C1070.31 472.084 1070.38 472.496 1070.37 472.836C1070.36 473.175 1070.29 473.45 1070.14 473.663C1070 473.875 1069.8 474.046 1069.54 474.175C1069.44 474.223 1069.35 474.249 1069.26 474.254C1069.18 474.261 1069.11 474.258 1069.06 474.246L1068.65 473.419C1068.81 473.403 1068.94 473.37 1069.04 473.32C1069.11 473.284 1069.17 473.238 1069.23 473.182C1069.28 473.124 1069.32 473.047 1069.35 472.95C1069.37 472.851 1069.38 472.728 1069.37 472.58C1069.36 472.428 1069.32 472.243 1069.26 472.023C1069.2 471.802 1069.11 471.542 1068.99 471.244C1068.88 470.944 1068.73 470.594 1068.54 470.194L1067.58 468.153L1071.51 466.195L1074.24 471.666L1073.3 472.135L1070.98 467.481Z" fill="white"/>
<path d="M1066.24 472.227C1066.09 471.924 1065.92 471.664 1065.73 471.446C1065.53 471.224 1065.32 471.055 1065.09 470.939C1064.86 470.823 1064.62 470.764 1064.37 470.762C1064.12 470.755 1063.87 470.817 1063.6 470.948C1063.34 471.079 1063.14 471.246 1062.99 471.45C1062.85 471.651 1062.75 471.877 1062.71 472.129C1062.66 472.381 1062.67 472.651 1062.73 472.941C1062.79 473.227 1062.89 473.521 1063.04 473.824C1063.19 474.131 1063.37 474.397 1063.57 474.621C1063.76 474.843 1063.97 475.012 1064.2 475.128C1064.43 475.244 1064.67 475.305 1064.92 475.312C1065.17 475.316 1065.42 475.252 1065.68 475.122C1065.95 474.991 1066.15 474.825 1066.3 474.625C1066.45 474.419 1066.54 474.19 1066.59 473.938C1066.63 473.686 1066.62 473.416 1066.56 473.126C1066.5 472.834 1066.4 472.534 1066.24 472.227ZM1067.18 471.759C1067.41 472.208 1067.55 472.642 1067.62 473.061C1067.68 473.477 1067.66 473.865 1067.57 474.225C1067.48 474.586 1067.31 474.913 1067.06 475.208C1066.81 475.497 1066.49 475.74 1066.09 475.939C1065.69 476.138 1065.3 476.249 1064.92 476.272C1064.54 476.292 1064.18 476.231 1063.84 476.087C1063.49 475.944 1063.17 475.722 1062.88 475.422C1062.58 475.119 1062.32 474.743 1062.1 474.293C1061.88 473.85 1061.74 473.421 1061.68 473.006C1061.61 472.591 1061.63 472.203 1061.72 471.842C1061.81 471.481 1061.98 471.156 1062.23 470.867C1062.47 470.575 1062.8 470.329 1063.2 470.13C1063.59 469.932 1063.98 469.822 1064.36 469.803C1064.75 469.777 1065.11 469.837 1065.45 469.98C1065.8 470.123 1066.12 470.345 1066.41 470.645C1066.71 470.945 1066.96 471.316 1067.18 471.759Z" fill="white"/>
<path d="M1053.21 472.782L1058.34 470.219L1058.78 471.098L1054.64 473.161L1055.75 475.378L1057.84 474.334C1058.28 474.115 1058.69 473.976 1059.07 473.917C1059.44 473.858 1059.78 473.87 1060.09 473.954C1060.4 474.037 1060.68 474.19 1060.91 474.412C1061.15 474.631 1061.36 474.912 1061.53 475.252C1061.7 475.586 1061.79 475.915 1061.82 476.241C1061.85 476.562 1061.81 476.871 1061.71 477.167C1061.6 477.458 1061.43 477.73 1061.18 477.983C1060.94 478.235 1060.63 478.455 1060.25 478.644L1056.95 480.292L1053.21 472.782ZM1057.51 478.914L1059.68 477.831C1059.89 477.729 1060.07 477.613 1060.22 477.482C1060.37 477.349 1060.49 477.2 1060.57 477.033C1060.64 476.863 1060.68 476.677 1060.67 476.474C1060.66 476.266 1060.59 476.037 1060.46 475.785C1060.34 475.536 1060.19 475.346 1060.03 475.215C1059.87 475.082 1059.69 475 1059.5 474.969C1059.3 474.935 1059.09 474.947 1058.87 475.004C1058.64 475.062 1058.4 475.155 1058.14 475.284L1056.19 476.257L1057.51 478.914Z" fill="white"/>
<path d="M1050.69 482.024L1051.76 481.492L1052.31 482.605L1051.24 483.138L1050.69 482.024Z" fill="white"/>
<path d="M1046.39 479.739L1044.3 480.784L1044.91 482.117C1045.22 482.791 1045.45 483.372 1045.59 483.859C1045.73 484.342 1045.79 484.754 1045.79 485.095C1045.78 485.433 1045.7 485.709 1045.56 485.922C1045.41 486.134 1045.21 486.305 1044.95 486.434C1044.86 486.482 1044.77 486.508 1044.68 486.513C1044.6 486.52 1044.53 486.517 1044.48 486.505L1044.07 485.677C1044.22 485.662 1044.35 485.629 1044.46 485.578C1044.53 485.543 1044.59 485.497 1044.64 485.441C1044.7 485.383 1044.74 485.306 1044.76 485.209C1044.79 485.11 1044.8 484.986 1044.79 484.838C1044.78 484.687 1044.74 484.501 1044.68 484.282C1044.62 484.06 1044.53 483.801 1044.41 483.503C1044.3 483.203 1044.14 482.853 1043.96 482.453L1043 480.412L1046.93 478.453L1049.65 483.925L1048.71 484.394L1046.39 479.739Z" fill="white"/>
<path d="M1036.5 483.655L1037.53 483.14L1041.21 486.869L1041.23 486.859L1040.46 481.678L1041.5 481.164L1042.24 487.897C1042.28 488.235 1042.31 488.532 1042.32 488.788C1042.34 489.043 1042.34 489.265 1042.33 489.454C1042.32 489.646 1042.29 489.811 1042.25 489.947C1042.21 490.081 1042.15 490.2 1042.07 490.304C1042 490.409 1041.9 490.503 1041.78 490.584C1041.66 490.668 1041.52 490.751 1041.35 490.834C1041.22 490.902 1041.11 490.949 1041.02 490.974C1040.94 491.001 1040.87 491.021 1040.8 491.033L1040.38 490.184C1040.45 490.174 1040.54 490.155 1040.65 490.126C1040.76 490.097 1040.87 490.056 1040.98 490.001C1041.15 489.915 1041.27 489.803 1041.33 489.665C1041.4 489.529 1041.43 489.37 1041.41 489.187L1041.33 488.263L1036.5 483.655Z" fill="white"/>
<path d="M986.767 334.233L983.624 328.063L983.577 328.087L983.105 336.099L980.203 337.577L974.988 327.342L977.646 325.988L980.861 332.298L980.898 332.279L981.411 324.069L984.2 322.648L989.415 332.883L986.767 334.233Z" fill="#333333"/>
<path d="M967.516 333.873L968.431 335.808C968.945 336.894 969.355 337.868 969.66 338.73C969.965 339.592 970.134 340.357 970.167 341.026C970.204 341.686 970.085 342.258 969.813 342.744C969.546 343.227 969.094 343.631 968.455 343.957C968.155 344.11 967.882 344.225 967.638 344.302C967.396 344.386 967.188 344.433 967.012 344.444L965.878 342.218C965.985 342.211 966.112 342.19 966.259 342.154C966.413 342.115 966.587 342.046 966.781 341.947C966.981 341.845 967.129 341.695 967.225 341.496C967.318 341.291 967.339 341 967.289 340.624C967.236 340.241 967.096 339.749 966.868 339.147C966.64 338.545 966.306 337.789 965.866 336.878L963.965 332.962L972.2 328.766L977.415 339.001L974.767 340.35L970.652 332.275L967.516 333.873Z" fill="#333333"/>
<path d="M962.466 346.616L959.323 340.447L959.276 340.471L958.803 348.482L955.902 349.96L950.688 339.725L953.344 338.371L956.56 344.681L956.597 344.662L957.109 336.452L959.898 335.031L965.113 345.267L962.466 346.616Z" fill="#333333"/>
<path d="M938.962 343.087L938.202 341.594L940.962 340.188L941.723 341.681C942.543 341.294 943.307 341.036 944.013 340.904C944.715 340.767 945.362 340.728 945.954 340.79C946.548 340.842 947.088 340.974 947.573 341.184C948.055 341.388 948.488 341.639 948.87 341.941C949.253 342.243 949.584 342.576 949.863 342.939C950.139 343.295 950.366 343.648 950.545 343.999C950.928 344.75 951.139 345.521 951.18 346.312C951.224 347.095 951.104 347.858 950.82 348.601C950.537 349.345 950.093 350.052 949.488 350.723C948.887 351.384 948.134 351.973 947.23 352.489L947.996 353.991L945.235 355.398L944.469 353.895C943.521 354.324 942.599 354.588 941.704 354.689C940.812 354.781 939.982 354.723 939.214 354.515C938.446 354.307 937.755 353.957 937.142 353.465C936.532 352.964 936.035 352.338 935.652 351.587C935.474 351.236 935.321 350.844 935.196 350.411C935.067 349.972 934.992 349.51 934.973 349.023C934.954 348.536 935.003 348.038 935.122 347.528C935.237 347.012 935.449 346.498 935.756 345.987C936.06 345.469 936.471 344.968 936.989 344.483C937.51 343.989 938.168 343.524 938.962 343.087ZM942.204 352.282C942.659 352.215 943.075 352.087 943.45 351.895L939.982 345.087C939.334 345.441 938.848 345.834 938.525 346.267C938.207 346.697 938.005 347.135 937.917 347.582C937.836 348.026 937.842 348.464 937.937 348.897C938.037 349.327 938.183 349.722 938.375 350.081C938.697 350.714 939.071 351.201 939.498 351.543C939.928 351.876 940.371 352.104 940.828 352.226C941.287 352.339 941.746 352.357 942.204 352.282ZM942.742 343.681L946.201 350.47C946.577 350.278 946.927 350.021 947.251 349.698C947.579 349.366 947.829 348.982 948.001 348.547C948.177 348.103 948.252 347.607 948.226 347.061C948.206 346.511 948.035 345.92 947.713 345.288C947.531 344.931 947.294 344.59 947.003 344.266C946.714 343.932 946.365 343.672 945.955 343.487C945.542 343.295 945.069 343.2 944.534 343.204C944.006 343.205 943.409 343.365 942.742 343.681Z" fill="#333333"/>
<path d="M933.028 361.621L929.563 363.387L924.357 360.598L923.837 362.224L925.488 365.463L922.83 366.817L917.615 356.582L920.273 355.228L922.253 359.116L924.104 353.276L927.634 351.477L925.576 357.884L933.028 361.621Z" fill="#333333"/>
<path d="M909.583 360.827C909.754 360.559 909.969 360.315 910.228 360.097C910.494 359.875 910.814 359.668 911.19 359.477C911.503 359.317 911.844 359.19 912.214 359.096C912.584 359.002 912.969 358.96 913.368 358.97C913.77 358.97 914.181 359.033 914.6 359.158C915.015 359.278 915.428 359.477 915.839 359.757C916.25 360.037 916.65 360.404 917.04 360.86C917.427 361.31 917.789 361.866 918.127 362.53C918.548 363.356 918.843 364.16 919.013 364.941C919.188 365.719 919.221 366.448 919.109 367.127C919.005 367.804 918.747 368.42 918.336 368.976C917.932 369.529 917.361 369.994 916.622 370.37C916.365 370.501 916.093 370.608 915.804 370.692C915.516 370.776 915.216 370.822 914.905 370.831C914.594 370.839 914.275 370.801 913.947 370.715C913.623 370.621 913.298 370.463 912.973 370.242L912.935 370.261L915.6 375.492L912.943 376.846L905.709 362.648L908.244 361.356L908.99 362.821L909.028 362.802C909.053 362.402 909.11 362.042 909.199 361.721C909.284 361.394 909.413 361.096 909.583 360.827ZM913.027 368.63C913.282 368.713 913.555 368.747 913.848 368.732C914.136 368.711 914.444 368.617 914.769 368.452C915.095 368.286 915.351 368.092 915.538 367.871C915.721 367.643 915.855 367.402 915.938 367.147C916.02 366.891 916.059 366.627 916.054 366.354C916.055 366.077 916.028 365.807 915.973 365.544C915.914 365.274 915.837 365.022 915.741 364.787C915.648 364.542 915.552 364.323 915.453 364.129C915.271 363.772 915.047 363.433 914.78 363.111C914.514 362.79 914.217 362.531 913.889 362.336C913.567 362.137 913.212 362.022 912.825 361.99C912.439 361.959 912.036 362.05 911.616 362.264C911.191 362.48 910.877 362.755 910.675 363.086C910.48 363.414 910.364 363.769 910.33 364.149C910.301 364.526 910.339 364.917 910.442 365.322C910.546 365.726 910.689 366.107 910.87 366.464C910.969 366.658 911.087 366.866 911.224 367.088C911.364 367.301 911.526 367.51 911.709 367.716C911.89 367.916 912.089 368.098 912.307 368.263C912.532 368.425 912.772 368.547 913.027 368.63Z" fill="#333333"/>
<path d="M901.717 369.529C901.804 369.469 901.895 369.399 901.989 369.32C902.088 369.237 902.171 369.144 902.236 369.04C902.298 368.929 902.335 368.808 902.347 368.676C902.355 368.538 902.315 368.381 902.225 368.206C902.139 368.037 902.033 367.898 901.906 367.789C901.783 367.67 901.633 367.593 901.457 367.556C901.277 367.514 901.067 367.519 900.825 367.571C900.59 367.62 900.316 367.724 900.003 367.883C899.646 368.065 899.377 368.249 899.196 368.436C899.019 368.613 898.901 368.8 898.842 368.995C898.781 369.184 898.767 369.38 898.8 369.584C898.83 369.782 898.881 369.984 898.955 370.191L896.298 371.545C896.234 371.42 896.165 371.238 896.091 371C896.02 370.752 895.971 370.47 895.943 370.153C895.922 369.833 895.94 369.488 895.997 369.12C896.06 368.749 896.195 368.373 896.403 367.991C896.613 367.6 896.914 367.214 897.304 366.834C897.694 366.454 898.209 366.096 898.851 365.762C899.765 365.296 900.551 365.014 901.21 364.914C901.873 364.806 902.437 364.822 902.903 364.963C903.372 365.094 903.754 365.318 904.049 365.633C904.346 365.938 904.588 366.273 904.773 366.636L907.538 372.063C907.694 372.37 907.839 372.616 907.972 372.8C908.109 372.975 908.236 373.107 908.353 373.198C908.466 373.282 908.572 373.334 908.67 373.356C908.77 373.367 908.868 373.365 908.962 373.349L909.177 373.771L906.238 375.269C906.127 375.175 905.991 375.047 905.83 374.885C905.671 374.714 905.52 374.487 905.377 374.205C905.279 374.523 905.176 374.824 905.068 375.108C904.966 375.388 904.828 375.66 904.655 375.922C904.477 376.178 904.248 376.424 903.967 376.662C903.689 376.906 903.325 377.143 902.875 377.373C902.418 377.606 901.96 377.752 901.502 377.812C901.053 377.875 900.62 377.847 900.205 377.728C899.789 377.608 899.403 377.391 899.045 377.077C898.688 376.762 898.377 376.345 898.112 375.825C897.898 375.406 897.766 374.984 897.716 374.56C897.662 374.13 897.686 373.72 897.787 373.33C897.89 372.93 898.07 372.555 898.325 372.204C898.583 371.844 898.912 371.522 899.312 371.24L901.717 369.529ZM902.194 375.248C902.382 375.215 902.57 375.15 902.758 375.055C902.858 375.004 902.982 374.929 903.129 374.83C903.272 374.726 903.416 374.597 903.559 374.445C903.703 374.293 903.835 374.12 903.956 373.924C904.074 373.722 904.157 373.498 904.205 373.253C904.254 373.007 904.258 372.737 904.218 372.442C904.175 372.141 904.066 371.818 903.89 371.474L903.364 370.441C903.246 370.611 903.125 370.776 903 370.934C902.872 371.085 902.687 371.255 902.443 371.442L901.806 371.932C901.528 372.145 901.292 372.348 901.099 372.541C900.905 372.734 900.762 372.933 900.67 373.138C900.58 373.334 900.539 373.54 900.547 373.757C900.561 373.97 900.635 374.208 900.769 374.471C900.881 374.69 901.013 374.864 901.164 374.991C901.313 375.113 901.474 375.196 901.647 375.242C901.823 375.279 902.006 375.28 902.194 375.248Z" fill="#333333"/>
<path d="M879.438 371.539L890.63 365.836L897.664 379.639L894.781 381.108L888.958 369.68L883.541 372.441L889.364 383.868L886.471 385.342L879.438 371.539Z" fill="#333333"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M980.203 337.578L983.104 336.1L983.576 328.089L983.623 328.065L986.767 334.234L989.415 332.885L984.199 322.65L981.411 324.071L980.898 332.28L980.86 332.299L977.645 325.989L974.988 327.343L980.203 337.578ZM972.199 328.764L966.174 331.834L961.683 323.02L988.523 309.344L1002.72 337.208L975.88 350.883L969.593 338.545C969.296 337.729 968.908 336.816 968.43 335.806L967.515 333.871L970.651 332.273L974.766 340.349L977.414 338.999L972.199 328.764Z" fill="black"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M980.898 332.282L980.861 332.301L977.646 325.991L974.988 327.345L980.203 337.58L983.105 336.102L983.512 329.18L990.72 343.324L975.562 351.048C974.69 351.779 973.788 352.342 972.946 352.771C972.333 353.083 971.592 353.417 970.751 353.692C970.005 353.943 968.918 354.238 967.615 354.318L961.142 354.714L958.14 348.822L958.803 348.484L959.275 340.473L959.322 340.449L962.465 346.618L965.113 345.269L959.898 335.034L957.109 336.455L956.597 344.664L956.559 344.684L953.344 338.373L952.925 338.587L950.252 333.343L953.062 333.156L950.828 328.553L976.522 315.461L981.356 324.948L980.898 332.282ZM963.964 332.962L965.865 336.879C965.884 336.917 965.903 336.956 965.921 336.995C966.215 337.606 966.46 338.146 966.655 338.614C966.734 338.804 966.805 338.981 966.867 339.147C966.935 339.326 966.995 339.495 967.047 339.655C967.171 340.032 967.251 340.355 967.289 340.624C967.305 340.749 967.314 340.864 967.315 340.97C967.315 341.04 967.313 341.107 967.306 341.169C967.306 341.174 967.305 341.179 967.305 341.185C967.299 341.234 967.291 341.28 967.281 341.324C967.28 341.331 967.278 341.338 967.276 341.345C967.263 341.4 967.246 341.45 967.225 341.497C967.221 341.504 967.217 341.512 967.213 341.52C967.209 341.528 967.204 341.537 967.2 341.545C967.121 341.688 967.013 341.804 966.876 341.893C966.869 341.897 966.863 341.901 966.856 341.905C966.843 341.913 966.829 341.921 966.815 341.929C966.804 341.935 966.792 341.942 966.78 341.948C966.586 342.047 966.412 342.115 966.259 342.154C966.111 342.19 965.984 342.211 965.877 342.218L967.011 344.444C967.187 344.433 967.396 344.386 967.637 344.303C967.73 344.273 967.826 344.239 967.927 344.198C968.092 344.133 968.268 344.052 968.455 343.957C968.896 343.732 969.248 343.47 969.512 343.17C969.578 343.094 969.64 343.015 969.695 342.935C969.737 342.873 969.776 342.81 969.812 342.745C969.823 342.725 969.835 342.703 969.846 342.682C970.095 342.21 970.202 341.658 970.167 341.026C970.165 340.987 970.162 340.948 970.16 340.908C970.144 340.699 970.116 340.481 970.076 340.254C970.075 340.249 970.074 340.243 970.073 340.237C970.064 340.19 970.055 340.143 970.045 340.095C969.96 339.671 969.831 339.216 969.659 338.73C969.595 338.548 969.526 338.361 969.452 338.169C969.176 337.452 968.836 336.665 968.43 335.808L967.515 333.873L970.652 332.275L974.766 340.351L977.414 339.001L972.199 328.766L963.964 332.962Z" fill="black"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M955.901 349.961L958.803 348.482L959.274 340.471L959.321 340.447L962.465 346.616L965.113 345.267L959.898 335.032L957.109 336.453L956.596 344.662L956.559 344.682L953.343 338.371L950.686 339.725L955.901 349.961ZM950.686 344.293C950.642 344.194 950.594 344.095 950.544 343.997C950.365 343.646 950.138 343.293 949.862 342.937C949.682 342.703 949.481 342.483 949.259 342.275C949.136 342.159 949.006 342.048 948.869 341.94C948.524 341.667 948.137 341.435 947.71 341.242C947.664 341.221 947.619 341.201 947.572 341.182C947.364 341.092 947.145 341.016 946.916 340.955C946.613 340.874 946.291 340.819 945.953 340.789C945.361 340.727 944.714 340.765 944.012 340.903C943.306 341.034 942.543 341.292 941.722 341.679L940.962 340.186L940.054 340.648L937.381 335.402L964.221 321.727L968.712 330.541L963.964 332.96L965.865 336.877C965.885 336.919 965.906 336.961 965.926 337.003C965.936 337.025 965.946 337.046 965.956 337.067C966.344 337.877 966.643 338.559 966.854 339.113C966.859 339.124 966.863 339.135 966.867 339.145C967.094 339.747 967.235 340.239 967.288 340.622C967.303 340.738 967.312 340.845 967.314 340.944C967.318 341.169 967.288 341.352 967.224 341.495C967.128 341.693 966.98 341.844 966.78 341.946C966.744 341.964 966.709 341.981 966.674 341.997C966.522 342.069 966.383 342.121 966.258 342.152C966.111 342.188 965.984 342.209 965.877 342.216L967.011 344.442C967.187 344.431 967.395 344.384 967.636 344.301C967.881 344.223 968.153 344.108 968.454 343.955C968.653 343.853 968.835 343.744 968.998 343.627C969.287 343.42 969.519 343.188 969.694 342.933C969.737 342.871 969.776 342.807 969.812 342.743C970.084 342.257 970.203 341.684 970.166 341.024C970.141 340.515 970.036 339.949 969.853 339.327C969.796 339.133 969.731 338.933 969.659 338.728C969.354 337.867 968.944 336.892 968.43 335.806L967.515 333.871L969.812 332.701L978.418 349.59L951.578 363.266L947.087 354.452L947.995 353.989L947.229 352.487C947.839 352.139 948.379 351.758 948.851 351.345C949.079 351.144 949.291 350.937 949.488 350.721C950.092 350.05 950.536 349.343 950.819 348.599C950.892 348.409 950.954 348.216 951.005 348.023C951.056 347.833 951.095 347.642 951.125 347.45C951.182 347.075 951.201 346.695 951.179 346.311C951.178 346.29 951.177 346.27 951.176 346.25C951.144 345.743 951.042 345.244 950.869 344.753C950.815 344.599 950.754 344.446 950.686 344.293ZM947.714 349.112C947.826 348.934 947.921 348.745 948.001 348.545C948.176 348.101 948.251 347.606 948.225 347.059C948.205 346.509 948.034 345.918 947.712 345.286C947.53 344.929 947.293 344.588 947.002 344.264C946.937 344.189 946.869 344.118 946.799 344.051C946.775 344.028 946.751 344.006 946.727 343.984C946.499 343.781 946.242 343.615 945.954 343.485C945.586 343.314 945.169 343.221 944.704 343.205C944.648 343.204 944.591 343.203 944.533 343.203C944.227 343.204 943.898 343.257 943.545 343.364C943.29 343.441 943.022 343.546 942.741 343.679L946.201 350.468C946.576 350.276 946.926 350.019 947.25 349.696C947.427 349.517 947.582 349.322 947.714 349.112Z" fill="black"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M951.008 348.022C951.005 348.031 951.003 348.04 951 348.049C950.951 348.235 950.89 348.419 950.82 348.602C950.704 348.906 950.562 349.203 950.393 349.494L950.391 349.497C950.146 349.919 949.845 350.328 949.488 350.724C949.303 350.927 949.105 351.124 948.891 351.313C948.885 351.318 948.879 351.323 948.873 351.328C948.396 351.749 947.848 352.137 947.23 352.49L947.995 353.992L945.234 355.399L944.469 353.896C943.826 354.186 943.196 354.401 942.578 354.541C942.564 354.545 942.549 354.548 942.534 354.551C942.255 354.613 941.978 354.659 941.704 354.69C941.189 354.743 940.694 354.746 940.221 354.699C940.203 354.697 940.185 354.695 940.167 354.693C939.839 354.658 939.522 354.599 939.214 354.516C939.025 354.465 938.84 354.405 938.66 354.336C938.652 354.333 938.643 354.33 938.634 354.326C938.537 354.289 938.442 354.249 938.347 354.207C938.124 354.106 937.91 353.992 937.703 353.863C937.688 353.854 937.673 353.845 937.659 353.836C937.481 353.723 937.308 353.6 937.141 353.466C936.636 353.051 936.209 352.551 935.86 351.964C935.787 351.843 935.718 351.717 935.652 351.588C935.644 351.572 935.637 351.557 935.63 351.541C935.622 351.525 935.613 351.509 935.605 351.493C935.562 351.406 935.521 351.316 935.482 351.223C935.375 350.971 935.279 350.701 935.195 350.413C935.116 350.145 935.059 349.867 935.021 349.581C935.019 349.566 935.016 349.551 935.014 349.535C934.993 349.368 934.98 349.198 934.974 349.024C934.961 348.71 934.976 348.39 935.021 348.066C935.044 347.902 935.075 347.736 935.112 347.569C935.115 347.556 935.118 347.542 935.121 347.529C935.154 347.383 935.194 347.237 935.242 347.092C935.246 347.081 935.249 347.071 935.253 347.06C935.374 346.701 935.541 346.344 935.755 345.988C935.982 345.602 936.268 345.225 936.613 344.858C936.617 344.854 936.62 344.851 936.623 344.848C936.738 344.725 936.86 344.604 936.988 344.484C937.497 344.002 938.136 343.547 938.906 343.119C938.925 343.109 938.943 343.098 938.962 343.088L938.201 341.595L940.962 340.189L941.724 341.682C941.743 341.672 941.761 341.663 941.781 341.654C942.579 341.283 943.324 341.033 944.013 340.905C944.184 340.872 944.351 340.844 944.516 340.823C944.521 340.822 944.526 340.821 944.531 340.821C945.037 340.755 945.51 340.746 945.953 340.792C946.353 340.827 946.728 340.897 947.078 341.004C947.087 341.006 947.095 341.009 947.104 341.012C947.265 341.062 947.422 341.119 947.573 341.185C947.585 341.19 947.599 341.195 947.612 341.201C947.769 341.268 947.92 341.341 948.066 341.419C948.355 341.573 948.623 341.748 948.87 341.943C948.999 342.045 949.121 342.15 949.238 342.258C949.253 342.271 949.267 342.285 949.281 342.298C949.495 342.5 949.689 342.714 949.863 342.939C950.047 343.177 950.209 343.413 950.35 343.648C950.396 343.725 950.44 343.802 950.482 343.878C950.504 343.919 950.524 343.959 950.545 343.999C950.61 344.127 950.67 344.256 950.725 344.385C950.994 345.014 951.146 345.657 951.18 346.314C951.191 346.517 951.191 346.719 951.18 346.92C951.18 346.932 951.179 346.943 951.178 346.955C951.163 347.212 951.13 347.467 951.078 347.72C951.058 347.821 951.034 347.922 951.008 348.022ZM947.716 349.112C947.827 348.935 947.922 348.747 948.001 348.548C948.116 348.257 948.188 347.945 948.216 347.61C948.231 347.433 948.234 347.251 948.225 347.062C948.219 346.874 948.194 346.68 948.152 346.482C948.151 346.478 948.15 346.473 948.149 346.469C948.075 346.131 947.95 345.778 947.773 345.412C947.754 345.371 947.733 345.33 947.712 345.289C947.631 345.13 947.539 344.973 947.436 344.821C947.434 344.818 947.434 344.816 947.432 344.813C947.31 344.633 947.173 344.458 947.021 344.287C947.015 344.28 947.009 344.273 947.003 344.267C946.845 344.084 946.668 343.923 946.474 343.785C946.468 343.78 946.461 343.776 946.454 343.771C946.299 343.663 946.134 343.568 945.956 343.488C945.881 343.453 945.804 343.422 945.725 343.393C945.712 343.388 945.699 343.384 945.685 343.379C945.402 343.282 945.092 343.226 944.758 343.21C944.685 343.207 944.61 343.206 944.534 343.206C944.51 343.206 944.486 343.207 944.462 343.207C944.454 343.207 944.447 343.208 944.44 343.208C944.296 343.213 944.147 343.23 943.993 343.258C943.731 343.305 943.455 343.386 943.164 343.499C943.092 343.527 943.021 343.557 942.948 343.589C942.88 343.618 942.811 343.649 942.742 343.682L946.201 350.471C946.445 350.346 946.678 350.194 946.901 350.014C947.02 349.917 947.137 349.812 947.251 349.699C947.327 349.622 947.399 349.541 947.467 349.458C947.496 349.423 947.525 349.388 947.552 349.352C947.597 349.292 947.639 349.231 947.68 349.168C947.69 349.152 947.701 349.137 947.711 349.121C947.713 349.118 947.714 349.115 947.716 349.112ZM938.396 346.454C938.213 346.732 938.076 347.014 937.988 347.299C937.986 347.307 937.984 347.316 937.982 347.324C937.956 347.41 937.934 347.497 937.917 347.583C937.882 347.77 937.865 347.956 937.862 348.142C937.862 348.15 937.86 348.158 937.86 348.166C937.858 348.412 937.883 348.656 937.936 348.898C937.937 348.901 937.937 348.903 937.938 348.906C937.991 349.13 938.056 349.344 938.133 349.549C938.134 349.552 938.137 349.555 938.138 349.557C938.207 349.74 938.286 349.915 938.375 350.082C938.391 350.114 938.406 350.145 938.423 350.176C938.611 350.531 938.817 350.839 939.04 351.099C939.048 351.108 939.057 351.117 939.065 351.126C939.203 351.284 939.346 351.423 939.498 351.544C939.642 351.656 939.789 351.757 939.936 351.845C940.227 352.019 940.525 352.146 940.828 352.227C941.031 352.277 941.233 352.308 941.436 352.321C941.444 352.322 941.453 352.322 941.461 352.323C941.481 352.324 941.501 352.325 941.521 352.326C941.633 352.33 941.743 352.329 941.855 352.322C941.891 352.32 941.926 352.317 941.962 352.314C942.043 352.306 942.123 352.296 942.204 352.283C942.334 352.264 942.462 352.239 942.586 352.21C942.761 352.169 942.929 352.117 943.091 352.055C943.214 352.008 943.335 351.955 943.451 351.896L939.982 345.088C939.884 345.142 939.788 345.196 939.698 345.252C939.693 345.254 939.689 345.257 939.685 345.26C939.378 345.448 939.114 345.647 938.893 345.857C938.783 345.961 938.683 346.068 938.595 346.178C938.591 346.182 938.589 346.186 938.586 346.19C938.565 346.216 938.544 346.242 938.524 346.268C938.479 346.33 938.437 346.392 938.396 346.454ZM955.902 349.963L958.803 348.485L959.276 340.474L959.323 340.45L960.68 343.115C960.881 343.979 961.01 344.87 961.058 345.786C961.176 347.97 960.832 350.112 960.065 352.125C959.801 352.817 959.494 353.475 959.152 354.099L961.3 358.315L940.911 368.704L938.763 364.488C938.057 364.397 937.345 364.258 936.63 364.065C935.041 363.635 933.538 362.964 932.16 362.06L933.027 361.618L929.505 359.852C928.415 358.712 927.53 357.436 926.839 356.079C926.692 355.792 926.557 355.504 926.432 355.217L927.634 351.474L925.529 352.547C925.27 351.498 925.13 350.449 925.089 349.418C925.032 347.996 925.18 346.624 925.479 345.326C925.808 343.875 926.342 342.559 926.992 341.385L924.896 337.272L945.285 326.883L947.381 330.996C948.713 331.161 950.094 331.502 951.461 332.088C952.686 332.609 953.883 333.296 955 334.178C955.81 334.817 956.575 335.547 957.272 336.373L957.109 336.456L956.597 344.665L956.56 344.684L953.344 338.374L950.688 339.728L955.902 349.963Z" fill="black"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M954.954 361.548L927.411 375.581L924.394 385.103L921.164 378.764L918.507 380.118L913.664 370.614C913.758 370.652 913.853 370.685 913.947 370.712C914.274 370.798 914.593 370.836 914.904 370.828C914.921 370.827 914.938 370.827 914.954 370.826C915.247 370.814 915.531 370.768 915.804 370.689C916.092 370.605 916.365 370.498 916.621 370.367C916.692 370.331 916.761 370.294 916.829 370.256C917.373 369.953 917.818 369.598 918.164 369.19C918.224 369.12 918.282 369.047 918.336 368.973C918.746 368.417 919.004 367.801 919.109 367.124C919.182 366.677 919.193 366.209 919.142 365.72C919.115 365.465 919.072 365.204 919.012 364.938C918.995 364.861 918.977 364.783 918.958 364.705C918.783 363.998 918.506 363.271 918.127 362.527C917.938 362.156 917.741 361.819 917.537 361.514C917.376 361.275 917.21 361.056 917.039 360.857C916.649 360.401 916.249 360.034 915.838 359.754C915.738 359.685 915.636 359.621 915.535 359.562C915.278 359.412 915.019 359.293 914.76 359.206C914.706 359.188 914.653 359.171 914.599 359.155C914.547 359.14 914.496 359.125 914.445 359.112C914.079 359.015 913.72 358.967 913.367 358.967C913.21 358.963 913.054 358.967 912.901 358.98C912.667 358.999 912.437 359.037 912.214 359.093C911.844 359.187 911.502 359.314 911.189 359.474C910.813 359.665 910.493 359.872 910.228 360.094C910.048 360.245 909.89 360.409 909.753 360.584C909.692 360.662 909.635 360.742 909.583 360.824C909.412 361.093 909.284 361.391 909.198 361.718C909.19 361.747 909.183 361.775 909.175 361.805L904.31 352.255L944.323 331.867L941.384 341.015L940.962 340.187L938.201 341.594L938.962 343.087C938.167 343.524 937.509 343.989 936.988 344.483C936.471 344.968 936.06 345.469 935.756 345.986C935.448 346.498 935.237 347.012 935.122 347.528C935.003 348.038 934.953 348.536 934.973 349.023C934.992 349.51 935.066 349.973 935.195 350.412C935.321 350.844 935.473 351.236 935.652 351.586C935.72 351.72 935.791 351.849 935.866 351.974C936.21 352.549 936.629 353.041 937.124 353.45C937.13 353.455 937.136 353.46 937.141 353.465C937.206 353.517 937.27 353.566 937.336 353.615C937.9 354.029 938.526 354.328 939.214 354.515C939.876 354.694 940.584 354.762 941.338 354.718L954.954 361.548ZM940.039 345.201L938.434 350.196C938.414 350.159 938.394 350.12 938.374 350.081C938.183 349.721 938.037 349.326 937.936 348.897C937.842 348.464 937.835 348.026 937.917 347.582C938.005 347.135 938.207 346.697 938.524 346.267C938.848 345.834 939.333 345.441 939.981 345.087L940.039 345.201ZM927.634 351.473L924.103 353.272L922.253 359.111L920.272 355.224L917.615 356.578L922.83 366.813L925.487 365.459L923.837 362.22L924.357 360.594L929.563 363.383L933.027 361.617L925.576 357.88L927.634 351.473ZM912.542 368.412L910.336 364.082C910.377 363.726 910.49 363.393 910.674 363.083C910.876 362.752 911.19 362.477 911.616 362.261C911.959 362.086 912.292 361.993 912.613 361.982C912.684 361.98 912.755 361.982 912.825 361.987C913.054 362.006 913.272 362.054 913.478 362.132C913.58 362.17 913.679 362.215 913.776 362.268C913.814 362.288 913.851 362.31 913.888 362.333C914.17 362.501 914.43 362.716 914.666 362.977C914.705 363.02 914.743 363.063 914.78 363.108C914.956 363.321 915.113 363.541 915.252 363.769C915.324 363.886 915.39 364.005 915.452 364.126C915.551 364.32 915.647 364.539 915.74 364.784C915.836 365.019 915.913 365.271 915.972 365.541C916.016 365.752 916.043 365.967 916.051 366.187C916.053 366.241 916.054 366.296 916.053 366.351C916.059 366.624 916.02 366.888 915.937 367.144C915.861 367.377 915.743 367.599 915.583 367.81C915.568 367.829 915.553 367.849 915.537 367.868C915.35 368.089 915.094 368.283 914.769 368.449C914.443 368.614 914.136 368.708 913.847 368.729C913.555 368.744 913.281 368.71 913.026 368.627C912.858 368.572 912.697 368.5 912.542 368.412Z" fill="black"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M903.982 352.421L892.403 358.321L896.938 367.221C896.995 367.154 897.054 367.088 897.117 367.022C897.176 366.958 897.239 366.895 897.303 366.832C897.693 366.452 898.209 366.095 898.851 365.76C899.434 365.462 899.966 365.24 900.446 365.092C900.717 365.008 900.972 364.948 901.21 364.912C901.233 364.909 901.255 364.905 901.278 364.902C901.445 364.876 901.605 364.859 901.759 364.849C902.19 364.823 902.571 364.86 902.903 364.961C903.27 365.064 903.584 365.223 903.845 365.439C903.917 365.498 903.985 365.562 904.048 365.631C904.346 365.936 904.587 366.271 904.772 366.634L907.538 372.061C907.692 372.363 907.834 372.606 907.966 372.789C907.968 372.792 907.97 372.795 907.972 372.798C908.109 372.973 908.235 373.105 908.352 373.196C908.404 373.234 908.454 373.266 908.503 373.291C908.55 373.316 908.596 373.334 908.64 373.346C908.65 373.349 908.66 373.351 908.669 373.354C908.77 373.365 908.867 373.363 908.962 373.347L909.177 373.769L906.238 375.267C906.127 375.173 905.991 375.046 905.829 374.883C905.671 374.712 905.52 374.485 905.377 374.203C905.282 374.51 905.183 374.801 905.079 375.075C905.075 375.086 905.072 375.096 905.068 375.106C904.973 375.367 904.847 375.62 904.69 375.865C904.678 375.884 904.666 375.902 904.654 375.92C904.637 375.945 904.62 375.969 904.601 375.994C904.432 376.223 904.221 376.445 903.967 376.66C903.689 376.904 903.325 377.141 902.874 377.371C902.665 377.478 902.455 377.566 902.245 377.637L908.619 390.147L928.905 379.811L926.343 374.782C927.657 372.98 928.526 370.909 928.878 368.68C929.206 366.64 929.079 364.689 928.697 362.918L924.357 360.594L923.837 362.219L925.487 365.459L922.83 366.813L917.615 356.577L920.272 355.223L922.253 359.111L923.951 353.753C923.228 352.992 922.386 352.244 921.408 351.577C920.269 350.802 918.928 350.114 917.389 349.664C916.178 349.306 914.87 349.087 913.49 349.074C913.357 349.072 913.224 349.072 913.09 349.074L912.567 348.047L909.63 349.543C908.657 349.801 907.67 350.164 906.698 350.659C905.83 351.101 904.894 351.673 903.982 352.421ZM905.708 362.644L912.942 376.842L915.6 375.488L912.935 370.258L912.972 370.238C913.298 370.459 913.623 370.617 913.947 370.712C913.962 370.716 913.977 370.72 913.992 370.723C914.304 370.801 914.608 370.835 914.905 370.827C914.962 370.825 915.02 370.823 915.076 370.818C915.326 370.8 915.569 370.757 915.804 370.688C915.835 370.679 915.865 370.67 915.896 370.66C916.151 370.581 916.392 370.483 916.621 370.366C917.023 370.162 917.375 369.931 917.678 369.674C917.694 369.66 917.71 369.647 917.726 369.633C917.852 369.523 917.969 369.409 918.077 369.29C918.17 369.187 918.256 369.082 918.336 368.972C918.421 368.857 918.5 368.739 918.572 368.619C918.674 368.446 918.764 368.269 918.84 368.086C918.844 368.077 918.848 368.068 918.851 368.059C918.863 368.03 918.874 368.001 918.886 367.972C918.986 367.708 919.059 367.433 919.105 367.147C919.106 367.139 919.108 367.131 919.109 367.124C919.11 367.119 919.11 367.115 919.111 367.111C919.15 366.867 919.171 366.618 919.173 366.362C919.174 366.338 919.174 366.315 919.173 366.291C919.172 365.858 919.118 365.408 919.013 364.94L919.012 364.937C919.01 364.926 919.007 364.914 919.005 364.902C919.003 364.896 919.002 364.889 919 364.882C918.994 364.855 918.988 364.828 918.981 364.8C918.942 364.632 918.896 364.462 918.845 364.292C918.828 364.235 918.81 364.178 918.792 364.121C918.745 363.975 918.694 363.828 918.638 363.68C918.63 363.657 918.621 363.633 918.611 363.609C918.585 363.539 918.557 363.469 918.528 363.399C918.509 363.353 918.49 363.308 918.471 363.262C918.4 363.095 918.324 362.928 918.243 362.76C918.236 362.745 918.228 362.73 918.221 362.715C918.201 362.673 918.18 362.632 918.159 362.59C918.151 362.573 918.142 362.556 918.133 362.539C918.131 362.535 918.129 362.53 918.127 362.526C918.062 362.4 917.997 362.278 917.931 362.16C917.922 362.143 917.913 362.127 917.904 362.11C917.783 361.898 917.66 361.697 917.534 361.51C917.515 361.481 917.495 361.452 917.475 361.424C917.437 361.368 917.399 361.314 917.36 361.261C917.358 361.259 917.357 361.257 917.355 361.255C917.312 361.196 917.269 361.139 917.225 361.083C917.164 361.005 917.102 360.929 917.039 360.857C916.668 360.422 916.287 360.068 915.896 359.793C915.877 359.78 915.858 359.766 915.839 359.753C915.753 359.695 915.667 359.64 915.581 359.588C915.566 359.58 915.552 359.571 915.537 359.563C915.512 359.548 915.487 359.534 915.462 359.52C915.353 359.459 915.243 359.403 915.134 359.353C914.956 359.272 914.778 359.206 914.599 359.155C914.42 359.101 914.243 359.059 914.067 359.028C913.831 358.987 913.598 358.966 913.368 358.966C913.363 358.966 913.358 358.966 913.353 358.966C913.338 358.966 913.323 358.965 913.308 358.965C913.25 358.965 913.193 358.965 913.136 358.967C913.115 358.967 913.093 358.968 913.072 358.969C913.015 358.971 912.958 358.975 912.901 358.979C912.667 358.998 912.438 359.036 912.214 359.093C911.844 359.187 911.502 359.313 911.189 359.473C910.905 359.618 910.652 359.772 910.431 359.934C910.36 359.986 910.292 360.039 910.228 360.093C910.048 360.244 909.89 360.408 909.753 360.583C909.692 360.661 909.635 360.741 909.583 360.824C909.571 360.843 909.559 360.862 909.547 360.881C909.394 361.135 909.278 361.413 909.198 361.717C909.162 361.848 909.132 361.985 909.106 362.128C909.105 362.134 909.104 362.14 909.103 362.147C909.088 362.23 909.075 362.316 909.064 362.404C909.059 362.448 909.054 362.493 909.049 362.538C909.046 362.564 909.044 362.59 909.041 362.616C909.041 362.619 909.041 362.622 909.041 362.625C909.036 362.682 909.031 362.74 909.028 362.798L908.99 362.817L908.244 361.352L905.708 362.644ZM910.959 366.629C910.968 366.645 910.976 366.661 910.985 366.677C910.993 366.691 911 366.704 911.008 366.718C911.009 366.72 911.01 366.722 911.011 366.724C911.014 366.729 911.017 366.735 911.021 366.741C911.029 366.757 911.038 366.772 911.047 366.788C911.062 366.813 911.077 366.839 911.092 366.865C911.108 366.892 911.124 366.919 911.14 366.947C911.143 366.953 911.147 366.958 911.15 366.964C911.174 367.003 911.198 367.044 911.223 367.084C911.317 367.226 911.42 367.366 911.532 367.505C911.571 367.553 911.612 367.601 911.653 367.648C911.671 367.67 911.69 367.691 911.709 367.712C911.788 367.8 911.87 367.884 911.957 367.964C911.986 367.992 912.016 368.019 912.046 368.045C912.13 368.12 912.217 368.191 912.307 368.259C912.309 368.26 912.31 368.262 912.312 368.263C912.535 368.423 912.773 368.544 913.026 368.626C913.062 368.638 913.099 368.649 913.136 368.659C913.211 368.678 913.287 368.694 913.365 368.706C913.52 368.729 913.681 368.737 913.847 368.728C913.901 368.724 913.955 368.718 914.01 368.709C914.17 368.683 914.336 368.636 914.507 368.567C914.533 368.557 914.558 368.546 914.584 368.535C914.592 368.532 914.6 368.528 914.608 368.525C914.661 368.501 914.715 368.476 914.769 368.448C914.792 368.436 914.815 368.424 914.837 368.412C914.93 368.362 915.016 368.31 915.096 368.256C915.216 368.175 915.322 368.09 915.415 367.998C915.442 367.972 915.468 367.945 915.492 367.918C915.508 367.901 915.523 367.884 915.537 367.867C915.706 367.658 915.833 367.436 915.916 367.203C915.918 367.199 915.92 367.194 915.921 367.19C915.927 367.174 915.932 367.159 915.937 367.143C915.955 367.088 915.971 367.032 915.985 366.976C915.989 366.96 915.993 366.943 915.997 366.926C916.017 366.834 916.032 366.742 916.042 366.648C916.042 366.64 916.043 366.631 916.044 366.622C916.052 366.535 916.055 366.446 916.054 366.356C916.054 366.354 916.054 366.352 916.054 366.35C916.054 366.329 916.054 366.307 916.053 366.285C916.051 366.107 916.037 365.931 916.011 365.758C916.004 365.712 915.997 365.666 915.988 365.62C915.986 365.611 915.985 365.603 915.983 365.594C915.979 365.576 915.976 365.558 915.972 365.54C915.913 365.27 915.836 365.018 915.74 364.783C915.733 364.765 915.726 364.746 915.719 364.728C915.715 364.718 915.711 364.708 915.707 364.698C915.699 364.677 915.691 364.656 915.682 364.635C915.67 364.606 915.658 364.577 915.646 364.548C915.628 364.503 915.609 364.46 915.59 364.417C915.588 364.411 915.585 364.405 915.582 364.399C915.567 364.365 915.552 364.331 915.536 364.297C915.531 364.287 915.526 364.276 915.521 364.265C915.52 364.263 915.519 364.261 915.518 364.259C915.496 364.213 915.474 364.169 915.452 364.125C915.45 364.12 915.447 364.115 915.444 364.11C915.433 364.088 915.422 364.067 915.411 364.046C915.401 364.028 915.392 364.01 915.382 363.993C915.373 363.975 915.363 363.957 915.353 363.94C915.23 363.72 915.09 363.507 914.933 363.301C914.906 363.265 914.878 363.229 914.849 363.193C914.842 363.183 914.834 363.174 914.827 363.165C914.82 363.157 914.814 363.15 914.808 363.142C914.799 363.131 914.789 363.119 914.78 363.108C914.749 363.071 914.718 363.035 914.687 362.999C914.667 362.977 914.647 362.955 914.626 362.933C914.624 362.931 914.622 362.928 914.62 362.926C914.435 362.729 914.236 362.559 914.024 362.418C913.979 362.388 913.934 362.359 913.888 362.332C913.831 362.297 913.773 362.265 913.715 362.235C913.703 362.229 913.692 362.223 913.68 362.218C913.626 362.191 913.57 362.167 913.514 362.145C913.465 362.126 913.417 362.108 913.367 362.092L913.364 362.091C913.342 362.084 913.32 362.078 913.298 362.072C913.296 362.071 913.295 362.071 913.293 362.07C913.183 362.039 913.069 362.016 912.952 362C912.91 361.995 912.868 361.99 912.825 361.987C912.709 361.977 912.591 361.979 912.472 361.991C912.436 361.995 912.399 362 912.362 362.006C912.222 362.029 912.081 362.066 911.938 362.119C911.934 362.12 911.93 362.122 911.926 362.123C911.865 362.146 911.804 362.171 911.743 362.198C911.701 362.218 911.658 362.238 911.616 362.26C911.578 362.279 911.541 362.299 911.504 362.319C911.49 362.327 911.477 362.335 911.463 362.343C911.186 362.504 910.963 362.693 910.794 362.91C910.751 362.965 910.711 363.023 910.675 363.082C910.642 363.137 910.611 363.193 910.583 363.249C910.577 363.263 910.57 363.276 910.564 363.29C910.519 363.382 910.481 363.476 910.449 363.572C910.432 363.623 910.417 363.673 910.403 363.725C910.367 363.861 910.342 364.002 910.329 364.146C910.303 364.495 910.333 364.856 910.42 365.229C910.427 365.259 910.434 365.288 910.442 365.318C910.445 365.333 910.449 365.347 910.453 365.361C910.458 365.379 910.463 365.397 910.467 365.415C910.496 365.52 910.528 365.624 910.562 365.726C910.571 365.752 910.58 365.777 910.589 365.803C910.616 365.879 910.644 365.955 910.674 366.029C910.701 366.097 910.73 366.164 910.759 366.229C910.763 366.237 910.766 366.244 910.769 366.251C910.772 366.258 910.775 366.264 910.778 366.271C910.787 366.291 910.797 366.311 910.806 366.33C910.814 366.347 910.822 366.363 910.83 366.38C910.841 366.403 910.853 366.426 910.864 366.449C910.866 366.453 910.868 366.457 910.87 366.46C910.893 366.505 910.917 366.551 910.942 366.598C910.944 366.601 910.945 366.604 910.947 366.607C910.951 366.614 910.955 366.622 910.959 366.629ZM926.038 356.442C926.375 356.977 926.674 357.512 926.941 358.035C927.058 358.265 927.172 358.498 927.282 358.735L925.576 357.879L926.038 356.442ZM899.075 371.416C899.151 371.355 899.23 371.295 899.312 371.238L901.717 369.527C901.804 369.467 901.895 369.397 901.988 369.318C902.088 369.235 902.171 369.142 902.236 369.038C902.298 368.928 902.335 368.806 902.346 368.674C902.355 368.536 902.314 368.379 902.225 368.204C902.139 368.035 902.033 367.896 901.906 367.787C901.812 367.697 901.704 367.631 901.58 367.588C901.54 367.575 901.499 367.563 901.457 367.555C901.277 367.512 901.067 367.517 900.825 367.569C900.82 367.57 900.814 367.571 900.809 367.572C900.715 367.593 900.615 367.622 900.509 367.659C900.467 367.674 900.424 367.691 900.38 367.708C900.261 367.756 900.135 367.814 900.003 367.881C899.646 368.063 899.377 368.247 899.196 368.434C899.018 368.612 898.9 368.798 898.842 368.993C898.781 369.182 898.767 369.379 898.8 369.583C898.829 369.78 898.881 369.983 898.955 370.189L898.554 370.393L899.075 371.416ZM901.806 371.93C901.528 372.143 901.292 372.346 901.098 372.539C900.905 372.732 900.762 372.931 900.669 373.136C900.58 373.332 900.539 373.538 900.547 373.755C900.561 373.968 900.635 374.206 900.769 374.469C900.881 374.688 901.012 374.862 901.164 374.989C901.313 375.111 901.474 375.195 901.647 375.24C901.823 375.277 902.005 375.278 902.194 375.246C902.382 375.213 902.57 375.148 902.758 375.053C902.858 375.002 902.981 374.927 903.128 374.828C903.272 374.724 903.416 374.595 903.559 374.443C903.614 374.386 903.667 374.324 903.718 374.26C903.749 374.221 903.78 374.181 903.81 374.139C903.86 374.07 903.909 373.998 903.956 373.922C903.962 373.911 903.968 373.9 903.975 373.889C904.083 373.696 904.159 373.483 904.205 373.251C904.254 373.005 904.258 372.735 904.218 372.44C904.189 372.239 904.131 372.028 904.043 371.808C904.012 371.731 903.978 371.652 903.94 371.572C903.924 371.539 903.907 371.505 903.89 371.472L903.364 370.439C903.246 370.609 903.124 370.774 903 370.932C902.872 371.083 902.687 371.253 902.443 371.44L901.806 371.93Z" fill="black"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M908.961 373.348C908.867 373.364 908.769 373.366 908.669 373.355C908.586 373.337 908.498 373.296 908.404 373.234C908.387 373.222 908.369 373.21 908.352 373.197C908.286 373.146 908.218 373.083 908.146 373.006C908.105 372.962 908.064 372.914 908.021 372.861C908.02 372.86 908.019 372.859 908.018 372.858C908.003 372.839 907.987 372.819 907.972 372.799C907.97 372.797 907.969 372.796 907.968 372.794C907.963 372.787 907.957 372.779 907.951 372.771C907.897 372.694 907.841 372.607 907.783 372.511C907.705 372.379 907.622 372.23 907.537 372.062L904.772 366.635C904.61 366.318 904.405 366.022 904.158 365.749C904.122 365.709 904.085 365.67 904.048 365.632C904.036 365.619 904.023 365.606 904.011 365.594C903.973 365.555 903.933 365.517 903.893 365.482C903.863 365.456 903.833 365.43 903.802 365.406C903.55 365.207 903.25 365.059 902.902 364.962C902.661 364.889 902.394 364.849 902.1 364.843C902.072 364.843 902.044 364.842 902.016 364.842C901.765 364.843 901.497 364.866 901.21 364.913C900.934 364.955 900.637 365.028 900.318 365.133C900.312 365.135 900.306 365.137 900.3 365.139C899.915 365.267 899.498 365.441 899.049 365.661C899.03 365.671 899.011 365.68 898.992 365.689C898.991 365.69 898.989 365.691 898.987 365.692C898.971 365.7 898.955 365.708 898.939 365.716C898.928 365.721 898.917 365.727 898.906 365.732C898.888 365.742 898.869 365.751 898.85 365.761C898.659 365.86 898.48 365.962 898.311 366.065C898.31 366.066 898.309 366.067 898.308 366.067C898.167 366.154 898.034 366.242 897.909 366.332C897.839 366.381 897.772 366.431 897.707 366.482C897.703 366.485 897.7 366.488 897.696 366.491C897.69 366.495 897.685 366.5 897.679 366.504C897.674 366.508 897.669 366.512 897.663 366.516C897.658 366.52 897.653 366.524 897.648 366.529C897.608 366.561 897.569 366.593 897.531 366.626C897.505 366.647 897.48 366.669 897.455 366.691C897.445 366.701 897.434 366.71 897.424 366.72C897.382 366.757 897.342 366.795 897.303 366.833C897.301 366.834 897.3 366.836 897.299 366.837C897.298 366.838 897.296 366.839 897.295 366.84C897.285 366.851 897.274 366.861 897.263 366.872C897.043 367.09 896.853 367.31 896.691 367.532C896.689 367.536 896.686 367.539 896.683 367.543C896.622 367.627 896.566 367.711 896.514 367.796C896.494 367.828 896.475 367.861 896.456 367.893C896.437 367.925 896.419 367.958 896.402 367.99C896.373 368.043 896.346 368.095 896.32 368.148C896.316 368.155 896.312 368.163 896.309 368.171C896.299 368.191 896.289 368.211 896.28 368.23C896.268 368.256 896.257 368.281 896.246 368.306C896.141 368.544 896.064 368.779 896.016 369.013C896.008 369.048 896.002 369.084 895.996 369.119C895.988 369.169 895.981 369.218 895.975 369.266C895.941 369.528 895.928 369.778 895.936 370.015C895.936 370.025 895.936 370.036 895.937 370.046C895.938 370.082 895.94 370.117 895.942 370.152C895.953 370.274 895.967 370.39 895.983 370.501C895.985 370.511 895.986 370.52 895.988 370.529C896.006 370.646 896.028 370.758 896.054 370.863C896.065 370.909 896.077 370.954 896.09 370.998V370.999C896.095 371.015 896.1 371.03 896.104 371.044C896.105 371.046 896.105 371.048 896.106 371.05C896.109 371.059 896.112 371.068 896.115 371.077C896.128 371.117 896.14 371.155 896.153 371.191C896.164 371.222 896.174 371.253 896.185 371.282C896.198 371.317 896.211 371.35 896.223 371.381C896.249 371.443 896.273 371.498 896.297 371.544L898.954 370.19C898.953 370.187 898.952 370.183 898.95 370.179C898.943 370.158 898.936 370.137 898.929 370.117C898.922 370.096 898.916 370.076 898.909 370.056C898.899 370.023 898.889 369.99 898.88 369.957C898.876 369.943 898.872 369.929 898.868 369.915C898.867 369.909 898.865 369.904 898.864 369.898C898.844 369.822 898.827 369.746 898.813 369.671C898.809 369.646 898.805 369.621 898.801 369.597C898.8 369.592 898.799 369.588 898.799 369.584C898.797 369.573 898.796 369.563 898.794 369.552C898.784 369.481 898.78 369.411 898.782 369.342C898.782 369.323 898.783 369.304 898.785 369.286C898.785 369.282 898.785 369.278 898.785 369.274C898.793 369.179 898.812 369.086 898.841 368.994C898.845 368.984 898.848 368.973 898.851 368.963C898.884 368.863 898.933 368.766 898.998 368.671C899.011 368.652 899.025 368.633 899.039 368.614C899.072 368.569 899.11 368.525 899.15 368.482C899.153 368.479 899.156 368.475 899.159 368.472C899.171 368.46 899.183 368.448 899.195 368.435C899.206 368.424 899.217 368.413 899.228 368.402C899.258 368.373 899.29 368.344 899.324 368.316C899.378 368.27 899.437 368.224 899.502 368.178C899.531 368.158 899.561 368.138 899.591 368.118C899.603 368.11 899.614 368.103 899.626 368.095C899.678 368.062 899.733 368.029 899.791 367.996C899.792 367.995 899.793 367.995 899.794 367.995C899.801 367.991 899.807 367.987 899.814 367.983C899.857 367.959 899.9 367.935 899.946 367.911C899.953 367.908 899.96 367.904 899.967 367.901C899.978 367.895 899.99 367.888 900.002 367.882C900.033 367.867 900.063 367.851 900.094 367.837C900.136 367.816 900.178 367.796 900.219 367.778C900.286 367.748 900.35 367.72 900.413 367.696C900.423 367.692 900.433 367.688 900.444 367.684C900.486 367.668 900.527 367.654 900.567 367.64C900.576 367.637 900.586 367.634 900.595 367.631C900.675 367.605 900.752 367.585 900.824 367.57C900.834 367.568 900.843 367.566 900.852 367.564C901.082 367.517 901.283 367.515 901.456 367.556C901.511 367.567 901.564 367.583 901.614 367.602C901.628 367.607 901.641 367.613 901.654 367.619C901.713 367.645 901.768 367.677 901.819 367.715C901.836 367.727 901.852 367.741 901.868 367.754C901.881 367.765 901.893 367.776 901.905 367.788C901.944 367.821 901.98 367.857 902.015 367.895C902.031 367.914 902.048 367.933 902.063 367.953C902.075 367.967 902.086 367.982 902.098 367.997C902.107 368.011 902.117 368.025 902.126 368.038C902.162 368.09 902.194 368.146 902.224 368.205C902.272 368.299 902.306 368.389 902.326 368.472C902.343 368.544 902.35 368.612 902.346 368.675C902.335 368.798 902.303 368.91 902.249 369.014C902.247 369.019 902.244 369.023 902.242 369.027C902.24 369.031 902.238 369.035 902.235 369.039C902.229 369.049 902.223 369.059 902.216 369.069C902.209 369.08 902.201 369.091 902.193 369.102C902.14 369.175 902.078 369.242 902.007 369.303C902 369.308 901.994 369.314 901.988 369.319C901.971 369.333 901.955 369.346 901.939 369.359C901.921 369.374 901.903 369.388 901.886 369.403C901.882 369.405 901.879 369.408 901.876 369.41C901.822 369.453 901.768 369.492 901.716 369.528L899.311 371.239C899.289 371.255 899.266 371.271 899.245 371.287C899.034 371.44 898.845 371.605 898.675 371.781C898.642 371.816 898.609 371.852 898.577 371.888C898.526 371.945 898.477 372.003 898.43 372.062C898.421 372.074 898.411 372.086 898.402 372.098C898.4 372.101 898.398 372.103 898.396 372.106C898.395 372.107 898.395 372.108 898.394 372.108C898.37 372.14 898.347 372.171 898.324 372.203C898.259 372.292 898.199 372.383 898.144 372.475C898.124 372.509 898.104 372.544 898.085 372.578C897.963 372.8 897.868 373.031 897.801 373.271C897.801 373.272 897.801 373.273 897.8 373.274C897.797 373.286 897.794 373.299 897.79 373.311C897.789 373.317 897.787 373.323 897.786 373.329C897.783 373.34 897.78 373.352 897.777 373.363C897.737 373.525 897.711 373.691 897.697 373.86C897.695 373.888 897.693 373.917 897.692 373.945C897.686 374.056 897.685 374.167 897.691 374.28C897.695 374.372 897.703 374.465 897.715 374.56C897.716 374.566 897.716 374.573 897.717 374.58C897.719 374.592 897.72 374.603 897.722 374.615C897.777 375.02 897.907 375.423 898.111 375.824C898.353 376.3 898.634 376.69 898.954 376.993C898.984 377.022 899.014 377.049 899.044 377.076C899.085 377.111 899.126 377.146 899.167 377.179L899.168 377.18C899.199 377.205 899.23 377.229 899.261 377.252C899.273 377.261 899.284 377.269 899.295 377.277C899.302 377.282 899.309 377.287 899.316 377.292C899.595 377.492 899.891 377.637 900.204 377.727C900.239 377.737 900.275 377.746 900.31 377.755C900.522 377.808 900.738 377.837 900.958 377.843C900.971 377.843 900.984 377.843 900.998 377.844C901.035 377.844 901.072 377.844 901.109 377.843C901.135 377.843 901.162 377.842 901.188 377.841C901.291 377.836 901.395 377.826 901.501 377.811C901.519 377.809 901.537 377.806 901.555 377.804C901.9 377.753 902.244 377.654 902.587 377.506C902.613 377.495 902.639 377.484 902.665 377.472C902.734 377.441 902.804 377.407 902.874 377.372C903.017 377.299 903.152 377.225 903.278 377.15C903.328 377.121 903.377 377.091 903.425 377.06C903.431 377.057 903.437 377.053 903.443 377.049C903.492 377.017 903.54 376.986 903.586 376.954C903.621 376.93 903.655 376.906 903.689 376.882C903.789 376.809 903.882 376.736 903.966 376.661C904.043 376.596 904.116 376.531 904.185 376.464C904.193 376.457 904.201 376.449 904.209 376.442C904.213 376.437 904.217 376.433 904.222 376.429C904.236 376.415 904.249 376.401 904.263 376.387C904.279 376.371 904.295 376.355 904.311 376.339C904.363 376.284 904.412 376.229 904.459 376.174C904.488 376.14 904.515 376.106 904.542 376.072C904.554 376.057 904.566 376.041 904.578 376.025C904.604 375.99 904.63 375.956 904.654 375.921C904.685 375.873 904.716 375.825 904.745 375.776C904.748 375.772 904.75 375.768 904.753 375.763C904.778 375.722 904.802 375.681 904.824 375.64C904.87 375.558 904.912 375.475 904.95 375.391C904.978 375.331 905.004 375.27 905.028 375.209C905.03 375.206 905.031 375.202 905.032 375.199C905.039 375.182 905.046 375.164 905.052 375.147C905.055 375.139 905.058 375.132 905.061 375.124C905.063 375.118 905.065 375.113 905.067 375.107C905.074 375.087 905.082 375.067 905.09 375.047C905.103 375.011 905.116 374.975 905.13 374.939C905.13 374.938 905.13 374.937 905.131 374.936C905.144 374.899 905.157 374.862 905.17 374.825C905.185 374.784 905.199 374.743 905.214 374.702C905.218 374.689 905.222 374.677 905.226 374.665C905.23 374.654 905.233 374.644 905.237 374.634C905.249 374.599 905.26 374.564 905.272 374.529C905.29 374.476 905.307 374.423 905.324 374.369C905.341 374.315 905.359 374.26 905.376 374.204C905.438 374.326 905.501 374.438 905.566 374.539C905.586 374.57 905.606 374.6 905.626 374.629C905.653 374.668 905.68 374.705 905.708 374.741C905.747 374.792 905.788 374.84 905.829 374.884C905.842 374.898 905.855 374.911 905.868 374.924C905.99 375.045 906.098 375.147 906.189 375.227C906.206 375.241 906.222 375.255 906.237 375.268L909.176 373.77L908.961 373.348ZM897.664 379.636L890.631 365.833L886.149 368.116C886.17 367.944 886.194 367.774 886.219 367.608L886.231 367.534L886.243 367.46C886.514 365.871 887.057 364.471 887.702 363.281C888.481 361.84 889.448 360.675 890.398 359.749C891.662 358.517 893.04 357.634 894.274 356.991L894.316 356.968L894.359 356.947C895.751 356.237 897.579 355.467 899.667 355.142C900.064 355.078 900.494 355.025 900.951 354.99L903.115 347.977L907.212 356.019C908.617 356.629 909.992 357.53 911.196 358.793C911.346 358.95 911.494 359.11 911.638 359.275C911.482 359.334 911.332 359.401 911.188 359.474C910.813 359.665 910.492 359.872 910.227 360.094C909.99 360.294 909.79 360.515 909.626 360.757C909.611 360.779 909.597 360.802 909.582 360.825C909.579 360.829 909.576 360.834 909.573 360.839C909.489 360.972 909.416 361.113 909.353 361.261C909.291 361.407 909.239 361.559 909.198 361.718C909.109 362.04 909.052 362.4 909.027 362.799L908.989 362.818L908.243 361.353L905.708 362.645L912.942 376.843L915.599 375.489L912.934 370.259L912.972 370.24C912.999 370.258 913.026 370.276 913.052 370.293C913.351 370.486 913.649 370.626 913.946 370.713C913.95 370.714 913.955 370.715 913.959 370.716C913.997 370.726 914.034 370.735 914.072 370.743C914.355 370.807 914.633 370.836 914.904 370.828C914.92 370.828 914.937 370.827 914.954 370.826C915.247 370.814 915.53 370.769 915.803 370.689C916.091 370.605 916.364 370.498 916.621 370.367C917.187 370.079 917.655 369.739 918.024 369.346L922.481 378.093L910.181 384.361C909.204 385.167 908.21 385.755 907.365 386.186C906.025 386.869 904.505 387.389 902.831 387.614C901.09 387.852 899.271 387.751 897.473 387.235C895.54 386.68 893.897 385.711 892.563 384.549L891.974 384.85L890.997 382.933C890.289 382.067 889.733 381.172 889.297 380.315C888.854 379.447 888.484 378.501 888.222 377.486L887.483 376.035C887.042 375.17 886.778 374.367 886.644 373.936L886.611 373.831L886.581 373.725C886.314 372.795 886.172 371.913 886.098 371.134L888.958 369.677L894.781 381.105L897.664 379.636ZM914.97 363.352L915.842 365.062C915.892 365.215 915.935 365.375 915.971 365.541C916.027 365.805 916.054 366.075 916.053 366.351C916.056 366.535 916.04 366.714 916.004 366.89C915.996 366.93 915.986 366.969 915.976 367.009C915.964 367.054 915.951 367.099 915.936 367.144C915.853 367.399 915.72 367.641 915.537 367.868C915.464 367.954 915.381 368.036 915.288 368.113C915.141 368.235 914.967 368.347 914.768 368.449C914.569 368.551 914.376 368.625 914.191 368.672C914.073 368.702 913.958 368.721 913.846 368.729C913.794 368.732 913.742 368.733 913.69 368.733C913.659 368.732 913.628 368.731 913.597 368.73C913.586 368.729 913.574 368.729 913.563 368.728C913.523 368.726 913.483 368.722 913.444 368.718C913.377 368.71 913.31 368.699 913.245 368.686C913.171 368.67 913.097 368.651 913.025 368.627C912.925 368.595 912.828 368.556 912.733 368.512C912.622 368.46 912.514 368.4 912.41 368.331C912.375 368.309 912.34 368.285 912.306 368.26C912.281 368.241 912.255 368.221 912.23 368.202C912.225 368.198 912.22 368.194 912.215 368.19C912.214 368.189 912.214 368.188 912.213 368.188C912.179 368.16 912.145 368.132 912.111 368.104C911.968 367.982 911.834 367.852 911.708 367.713C911.662 367.662 911.617 367.61 911.574 367.557C911.444 367.402 911.327 367.245 911.223 367.086C911.114 366.909 911.017 366.742 910.933 366.583C910.911 366.542 910.89 366.501 910.869 366.461C910.687 366.105 910.545 365.724 910.441 365.319C910.437 365.304 910.433 365.288 910.429 365.272C910.335 364.884 910.301 364.509 910.328 364.147C910.331 364.121 910.333 364.096 910.336 364.072C910.349 363.97 910.367 363.87 910.391 363.772C910.45 363.531 910.544 363.301 910.674 363.083C910.677 363.078 910.68 363.073 910.683 363.068C910.688 363.061 910.693 363.053 910.698 363.045C910.708 363.029 910.719 363.013 910.73 362.997C910.737 362.987 910.744 362.976 910.752 362.966C910.953 362.687 911.241 362.452 911.615 362.261C912.034 362.047 912.437 361.956 912.824 361.988C913.081 362.009 913.323 362.067 913.552 362.161C913.57 362.169 913.588 362.177 913.607 362.185L913.752 362.47L914.028 362.422C914.301 362.605 914.551 362.834 914.779 363.109C914.846 363.189 914.909 363.27 914.97 363.352ZM892.123 361.519C891.378 362.278 890.608 363.27 890.005 364.511L892.123 361.519ZM900.857 374.628C900.906 374.706 900.957 374.777 901.012 374.84C901.017 374.846 901.022 374.852 901.028 374.858C901.05 374.883 901.072 374.907 901.095 374.929C901.106 374.939 901.116 374.949 901.127 374.959C901.139 374.97 901.151 374.98 901.163 374.991C901.252 375.063 901.345 375.122 901.443 375.168C901.463 375.177 901.483 375.186 901.504 375.194C901.55 375.213 901.598 375.229 901.646 375.241C901.697 375.252 901.748 375.259 901.8 375.264C901.913 375.275 902.03 375.271 902.148 375.254C902.154 375.253 902.159 375.252 902.165 375.251C902.174 375.25 902.183 375.248 902.193 375.247C902.265 375.234 902.337 375.217 902.41 375.195C902.416 375.193 902.423 375.191 902.43 375.189C902.442 375.185 902.454 375.181 902.465 375.177C902.467 375.176 902.47 375.176 902.472 375.175C902.519 375.159 902.566 375.141 902.613 375.121C902.625 375.116 902.637 375.111 902.649 375.105C902.685 375.089 902.721 375.072 902.757 375.054C902.843 375.01 902.947 374.948 903.068 374.869C903.08 374.862 903.091 374.854 903.102 374.847C903.111 374.841 903.119 374.835 903.128 374.83C903.164 374.803 903.201 374.774 903.238 374.744C903.241 374.742 903.243 374.74 903.246 374.738C903.255 374.731 903.263 374.724 903.272 374.717C903.32 374.676 903.369 374.632 903.418 374.586C903.437 374.568 903.456 374.549 903.475 374.53C903.482 374.524 903.489 374.517 903.495 374.51C903.512 374.493 903.528 374.476 903.544 374.459C903.545 374.459 903.546 374.458 903.547 374.457C903.551 374.453 903.554 374.449 903.558 374.444C903.589 374.412 903.62 374.378 903.649 374.343C903.651 374.341 903.653 374.339 903.655 374.337C903.762 374.212 903.862 374.074 903.955 373.923C903.965 373.907 903.974 373.89 903.983 373.873C903.994 373.853 904.005 373.832 904.016 373.811C904.019 373.803 904.023 373.796 904.027 373.788C904.029 373.783 904.032 373.778 904.034 373.773C904.038 373.765 904.041 373.758 904.045 373.75C904.064 373.71 904.081 373.668 904.097 373.626C904.1 373.619 904.103 373.612 904.105 373.605L904.106 373.604C904.116 373.575 904.126 373.546 904.136 373.517C904.146 373.484 904.156 373.451 904.165 373.418C904.178 373.373 904.189 373.327 904.199 373.28C904.201 373.27 904.203 373.261 904.204 373.252C904.21 373.221 904.216 373.191 904.22 373.16C904.225 373.129 904.229 373.098 904.232 373.067C904.244 372.95 904.247 372.828 904.241 372.701C904.237 372.617 904.229 372.53 904.217 372.441C904.207 372.368 904.192 372.293 904.174 372.217C904.17 372.201 904.166 372.185 904.162 372.169C904.131 372.053 904.092 371.933 904.043 371.811C904.043 371.81 904.043 371.81 904.042 371.809C904.032 371.782 904.021 371.755 904.009 371.728C904.003 371.714 903.997 371.7 903.991 371.686C903.985 371.674 903.98 371.661 903.974 371.649C903.965 371.628 903.955 371.607 903.945 371.586C903.937 371.569 903.929 371.553 903.921 371.536C903.911 371.515 903.9 371.494 903.889 371.473L903.363 370.44C903.359 370.446 903.354 370.453 903.35 370.459C903.29 370.545 903.229 370.63 903.167 370.713C903.163 370.719 903.158 370.725 903.153 370.732C903.102 370.8 903.051 370.867 902.999 370.933C902.953 370.988 902.899 371.045 902.837 371.105C902.83 371.112 902.824 371.118 902.817 371.125C902.783 371.157 902.747 371.189 902.709 371.223C902.672 371.255 902.633 371.289 902.591 371.323C902.583 371.33 902.575 371.336 902.567 371.343C902.527 371.375 902.486 371.408 902.442 371.441L901.805 371.932C901.793 371.94 901.782 371.949 901.771 371.958C901.761 371.965 901.751 371.973 901.741 371.98C901.706 372.008 901.671 372.035 901.637 372.063C901.555 372.128 901.477 372.193 901.403 372.257C901.386 372.272 901.37 372.286 901.354 372.3C901.351 372.303 901.348 372.306 901.345 372.309C901.336 372.316 901.328 372.324 901.319 372.331C901.317 372.333 901.314 372.336 901.312 372.338C901.302 372.347 901.292 372.355 901.283 372.364C901.217 372.423 901.156 372.482 901.098 372.54C901.07 372.568 901.043 372.596 901.018 372.623C900.961 372.686 900.909 372.748 900.862 372.812C900.857 372.818 900.853 372.824 900.848 372.831C900.834 372.85 900.821 372.869 900.808 372.888C900.805 372.893 900.801 372.899 900.798 372.904C900.796 372.906 900.794 372.909 900.793 372.911C900.788 372.919 900.783 372.926 900.779 372.933C900.766 372.953 900.755 372.973 900.743 372.992C900.725 373.025 900.707 373.057 900.691 373.089C900.689 373.095 900.686 373.101 900.683 373.106C900.678 373.117 900.673 373.127 900.669 373.137C900.668 373.139 900.667 373.142 900.666 373.144C900.665 373.146 900.663 373.149 900.662 373.151C900.662 373.153 900.661 373.154 900.66 373.156C900.647 373.186 900.635 373.216 900.624 373.246C900.608 373.292 900.594 373.339 900.582 373.386C900.581 373.391 900.58 373.396 900.579 373.401C900.573 373.426 900.568 373.451 900.564 373.476C900.549 373.567 900.543 373.66 900.546 373.756C900.547 373.77 900.548 373.784 900.55 373.798C900.551 373.806 900.551 373.815 900.553 373.823C900.562 373.898 900.578 373.975 900.601 374.055C900.601 374.057 900.601 374.058 900.602 374.06C900.615 374.104 900.629 374.149 900.646 374.195C900.648 374.2 900.65 374.205 900.652 374.211C900.684 374.294 900.723 374.381 900.768 374.47C900.797 374.526 900.826 374.578 900.857 374.628Z" fill="black"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M866.133 367.208L894.954 352.523L901.261 364.901C901.244 364.904 901.227 364.906 901.21 364.909C900.551 365.008 899.764 365.291 898.85 365.757C898.633 365.87 898.431 365.986 898.243 366.104C897.874 366.336 897.561 366.577 897.303 366.829C896.913 367.209 896.613 367.594 896.402 367.986C896.195 368.367 896.059 368.744 895.996 369.115C895.939 369.483 895.921 369.827 895.943 370.148C895.97 370.465 896.019 370.747 896.09 370.995C896.164 371.233 896.233 371.415 896.297 371.54L898.955 370.186C898.881 369.979 898.829 369.777 898.799 369.579C898.766 369.375 898.78 369.179 898.842 368.99C898.9 368.795 899.018 368.608 899.196 368.431C899.243 368.383 899.296 368.334 899.355 368.286C899.522 368.149 899.738 368.013 900.002 367.878C900.315 367.719 900.589 367.615 900.825 367.566C901.066 367.514 901.277 367.509 901.456 367.551C901.632 367.588 901.782 367.665 901.906 367.784C902.032 367.893 902.139 368.032 902.225 368.201C902.314 368.376 902.354 368.533 902.346 368.671C902.334 368.803 902.298 368.924 902.236 369.035C902.17 369.139 902.088 369.232 901.988 369.315C901.894 369.394 901.804 369.464 901.716 369.524L899.311 371.235C898.911 371.517 898.582 371.839 898.324 372.199C898.069 372.55 897.89 372.925 897.786 373.325C897.685 373.715 897.662 374.125 897.715 374.555C897.766 374.979 897.898 375.401 898.111 375.82C898.376 376.34 898.687 376.757 899.045 377.072C899.402 377.386 899.789 377.603 900.204 377.723C900.522 377.814 900.85 377.852 901.188 377.836C901.291 377.832 901.396 377.822 901.501 377.807C901.959 377.747 902.417 377.601 902.874 377.368C903.325 377.138 903.689 376.901 903.967 376.657C904.154 376.499 904.318 376.336 904.459 376.169C904.53 376.086 904.595 376.002 904.654 375.917C904.828 375.654 904.966 375.383 905.067 375.103C905.175 374.819 905.278 374.518 905.376 374.2C905.52 374.482 905.671 374.709 905.829 374.88C905.991 375.042 906.127 375.17 906.237 375.264L906.478 375.141L910.969 383.955L882.148 398.64L866.133 367.208ZM902.792 375.032C902.885 374.982 902.997 374.913 903.128 374.825C903.272 374.721 903.415 374.592 903.559 374.44C903.702 374.288 903.834 374.115 903.955 373.919C904.073 373.717 904.156 373.493 904.205 373.248C904.253 373.002 904.257 372.732 904.217 372.437C904.174 372.136 904.065 371.813 903.89 371.468L903.363 370.436C903.245 370.606 903.124 370.77 902.999 370.928C902.872 371.08 902.686 371.25 902.442 371.437L901.805 371.927C901.652 372.044 901.512 372.159 901.384 372.27C901.28 372.36 901.185 372.449 901.098 372.536C900.905 372.729 900.762 372.928 900.669 373.133C900.579 373.329 900.539 373.535 900.546 373.751C900.561 373.965 900.635 374.203 900.769 374.466C900.88 374.685 901.012 374.859 901.164 374.986C901.312 375.108 901.473 375.191 901.646 375.237C901.823 375.274 902.005 375.275 902.193 375.242C902.382 375.21 902.57 375.145 902.757 375.05C902.768 375.044 902.78 375.038 902.792 375.032ZM888.959 369.673L883.541 372.434L889.363 383.861L886.471 385.335L879.438 371.532L890.631 365.828L897.664 379.632L894.781 381.101L888.959 369.673Z" fill="black"/>
<path d="M1021.88 665.438C1021.88 659.121 1016.76 654 1010.44 654C1004.12 654 999 659.121 999 665.438V665.508C999 671.825 1004.12 676.946 1010.44 676.946C1016.76 676.946 1021.88 671.825 1021.88 665.508V665.438Z" fill="#009FE3"/>
<path d="M1011.78 661.195H1014.69V668.853H1012.82V662.691H1012.79L1011.35 668.853H1009.54L1008.1 662.691H1008.07V668.853H1006.2V661.195H1009.19L1010.49 666.752H1010.52L1011.78 661.195Z" fill="white"/>
<path d="M1123.2 663.641H1124.33V666.825L1127.66 663.641H1129.14L1126.05 666.549L1129.19 670.225H1127.73L1125.16 667.237L1124.33 667.932V670.225H1123.2V663.641Z" fill="white"/>
<path d="M1116.13 663.641H1117.26V664.545H1117.29C1117.36 664.393 1117.45 664.25 1117.56 664.115C1117.68 663.979 1117.81 663.863 1117.97 663.764C1118.13 663.662 1118.31 663.582 1118.52 663.524C1118.73 663.467 1118.96 663.438 1119.23 663.438C1119.58 663.438 1119.92 663.506 1120.24 663.641C1120.57 663.776 1120.85 663.979 1121.1 664.25C1121.35 664.52 1121.55 664.86 1121.7 665.27C1121.85 665.676 1121.92 666.149 1121.92 666.69C1121.92 667.367 1121.85 667.942 1121.71 668.418C1121.58 668.889 1121.38 669.274 1121.13 669.574C1120.88 669.873 1120.58 670.09 1120.22 670.225C1119.86 670.361 1119.47 670.428 1119.03 670.428C1118.81 670.428 1118.61 670.399 1118.42 670.342C1118.23 670.285 1118.06 670.211 1117.91 670.121C1117.76 670.027 1117.63 669.924 1117.53 669.812C1117.42 669.699 1117.34 669.588 1117.29 669.481H1117.26V672.82H1116.13V663.641ZM1117.24 666.967C1117.24 667.324 1117.27 667.654 1117.34 667.957C1117.41 668.256 1117.52 668.516 1117.66 668.738C1117.81 668.959 1117.99 669.133 1118.21 669.26C1118.43 669.383 1118.69 669.445 1118.99 669.445C1119.3 669.445 1119.57 669.383 1119.8 669.26C1120.02 669.133 1120.21 668.959 1120.36 668.738C1120.51 668.516 1120.62 668.256 1120.69 667.957C1120.76 667.654 1120.79 667.324 1120.79 666.967C1120.79 666.594 1120.76 666.252 1120.69 665.94C1120.62 665.629 1120.51 665.36 1120.36 665.135C1120.21 664.91 1120.02 664.735 1119.8 664.613C1119.57 664.485 1119.3 664.422 1118.99 664.422C1118.69 664.422 1118.43 664.485 1118.21 664.613C1117.99 664.735 1117.81 664.91 1117.66 665.135C1117.52 665.36 1117.41 665.629 1117.34 665.94C1117.27 666.252 1117.24 666.594 1117.24 666.967Z" fill="white"/>
<path d="M1109.17 665.615C1109.18 665.213 1109.26 664.875 1109.4 664.6C1109.54 664.322 1109.73 664.096 1109.97 663.924C1110.2 663.752 1110.48 663.629 1110.81 663.555C1111.14 663.477 1111.49 663.438 1111.88 663.438C1112.2 663.438 1112.51 663.471 1112.81 663.537C1113.11 663.602 1113.38 663.709 1113.61 663.856C1113.84 664 1114.03 664.188 1114.17 664.422C1114.31 664.651 1114.39 664.932 1114.39 665.264V669.094C1114.39 669.201 1114.41 669.293 1114.47 669.371C1114.53 669.445 1114.62 669.481 1114.75 669.481C1114.81 669.481 1114.86 669.477 1114.93 669.469C1114.99 669.457 1115.05 669.445 1115.12 669.432V670.213C1115.02 670.238 1114.93 670.26 1114.83 670.281C1114.74 670.301 1114.64 670.311 1114.51 670.311C1114.31 670.311 1114.14 670.295 1114 670.262C1113.86 670.229 1113.74 670.176 1113.64 670.102C1113.55 670.024 1113.47 669.926 1113.42 669.807C1113.37 669.684 1113.33 669.535 1113.32 669.358C1113.18 669.51 1113.03 669.652 1112.87 669.783C1112.72 669.91 1112.54 670.022 1112.35 670.121C1112.16 670.215 1111.94 670.289 1111.7 670.342C1111.47 670.399 1111.2 670.428 1110.9 670.428C1110.65 670.428 1110.4 670.387 1110.16 670.305C1109.92 670.223 1109.7 670.102 1109.51 669.942C1109.32 669.783 1109.17 669.586 1109.06 669.352C1108.94 669.115 1108.88 668.84 1108.88 668.529C1108.88 668.188 1108.94 667.895 1109.06 667.649C1109.17 667.399 1109.32 667.192 1109.5 667.029C1109.69 666.86 1109.9 666.731 1110.14 666.641C1110.37 666.551 1110.62 666.492 1110.86 666.463L1112.71 666.235C1112.89 666.215 1113.03 666.147 1113.12 666.033C1113.23 665.914 1113.28 665.725 1113.28 665.467C1113.28 665.069 1113.15 664.785 1112.89 664.613C1112.63 664.436 1112.25 664.348 1111.77 664.348C1111.27 664.348 1110.89 664.455 1110.65 664.668C1110.4 664.877 1110.26 665.192 1110.23 665.615H1109.17ZM1113.25 666.875C1113.16 666.94 1113.05 666.996 1112.92 667.041C1112.78 667.082 1112.64 667.117 1112.48 667.145C1112.32 667.174 1112.15 667.201 1111.97 667.225C1111.79 667.246 1111.61 667.268 1111.43 667.293C1111.22 667.322 1111.03 667.363 1110.86 667.416C1110.69 667.469 1110.54 667.539 1110.41 667.625C1110.29 667.711 1110.19 667.814 1110.12 667.938C1110.05 668.056 1110.01 668.199 1110.01 668.363C1110.01 668.551 1110.04 668.717 1110.1 668.861C1110.16 669.004 1110.24 669.125 1110.35 669.223C1110.45 669.322 1110.58 669.395 1110.73 669.445C1110.87 669.494 1111.04 669.518 1111.21 669.518C1111.32 669.518 1111.45 669.506 1111.59 669.481C1111.74 669.453 1111.89 669.412 1112.04 669.358C1112.19 669.305 1112.34 669.238 1112.48 669.156C1112.63 669.07 1112.76 668.967 1112.87 668.848C1112.99 668.729 1113.08 668.594 1113.15 668.442C1113.22 668.291 1113.25 668.121 1113.25 667.932V666.875Z" fill="white"/>
<path d="M1100.19 661.188H1107.41V670.225H1106.2V662.246H1101.4V670.225H1100.19V661.188Z" fill="white"/>
<path d="M1091.01 661.086C1091.06 661.348 1091.17 661.557 1091.34 661.713C1091.51 661.865 1091.75 661.94 1092.08 661.94C1092.41 661.94 1092.66 661.867 1092.83 661.719C1093 661.567 1093.11 661.356 1093.16 661.086H1094.21C1094.21 661.332 1094.15 661.555 1094.05 661.756C1093.95 661.953 1093.8 662.121 1093.61 662.26C1093.43 662.399 1093.21 662.508 1092.94 662.586C1092.68 662.66 1092.4 662.697 1092.08 662.697C1091.77 662.697 1091.48 662.66 1091.22 662.586C1090.96 662.512 1090.74 662.406 1090.56 662.266C1090.37 662.127 1090.23 661.959 1090.12 661.762C1090.02 661.561 1089.97 661.336 1089.96 661.086H1091.01ZM1089.23 663.643H1090.36V668.69H1090.39L1093.62 663.643H1094.92V670.227H1093.78V665.18H1093.75L1090.53 670.227H1089.23V663.643Z" fill="white"/>
<path d="M1081.88 663.641H1083.01V668.688H1083.03L1086.27 663.641H1087.56V670.225H1086.43V665.178H1086.4L1083.17 670.225H1081.88V663.641Z" fill="white"/>
<path d="M1074.98 663.641H1076.11V666.825L1079.44 663.641H1080.92L1077.83 666.549L1080.97 670.225H1079.51L1076.94 667.237L1076.11 667.932V670.225H1074.98V663.641Z" fill="white"/>
<path d="M1073.86 667.908C1073.84 668.067 1073.81 668.242 1073.76 668.43C1073.72 668.619 1073.65 668.807 1073.56 668.996C1073.47 669.18 1073.35 669.358 1073.21 669.531C1073.07 669.703 1072.9 669.856 1072.69 669.992C1072.49 670.123 1072.25 670.227 1071.98 670.305C1071.7 670.387 1071.39 670.428 1071.04 670.428C1070.85 670.428 1070.64 670.404 1070.43 670.354C1070.22 670.309 1070.01 670.231 1069.8 670.121C1069.6 670.01 1069.41 669.869 1069.23 669.697C1069.05 669.52 1068.89 669.303 1068.75 669.045C1068.61 668.787 1068.5 668.488 1068.42 668.147C1068.34 667.803 1068.3 667.41 1068.3 666.967C1068.3 666.422 1068.38 665.932 1068.53 665.498C1068.69 665.059 1068.89 664.688 1069.15 664.385C1069.41 664.082 1069.72 663.848 1070.06 663.684C1070.41 663.52 1070.77 663.438 1071.16 663.438C1071.5 663.438 1071.8 663.475 1072.07 663.549C1072.33 663.623 1072.56 663.721 1072.76 663.844C1072.96 663.967 1073.12 664.11 1073.26 664.274C1073.39 664.434 1073.5 664.604 1073.58 664.785C1073.67 664.961 1073.73 665.141 1073.77 665.326C1073.82 665.51 1073.85 665.686 1073.86 665.854H1072.8C1072.75 665.408 1072.59 665.057 1072.34 664.803C1072.09 664.549 1071.73 664.422 1071.28 664.422C1070.97 664.422 1070.69 664.485 1070.46 664.613C1070.23 664.74 1070.04 664.918 1069.88 665.147C1069.73 665.373 1069.62 665.647 1069.54 665.971C1069.47 666.291 1069.43 666.643 1069.43 667.029C1069.43 667.463 1069.47 667.838 1069.55 668.154C1069.63 668.465 1069.75 668.723 1069.9 668.928C1070.05 669.129 1070.24 669.279 1070.45 669.377C1070.68 669.471 1070.93 669.518 1071.2 669.518C1071.4 669.518 1071.59 669.483 1071.76 669.414C1071.94 669.34 1072.1 669.236 1072.24 669.1C1072.38 668.961 1072.5 668.791 1072.59 668.59C1072.69 668.389 1072.76 668.162 1072.8 667.908H1073.86Z" fill="white"/>
<path d="M1061.79 663.641H1064.59C1065.39 663.641 1065.99 663.791 1066.39 664.09C1066.79 664.389 1066.99 664.823 1066.99 665.393C1066.99 665.696 1066.92 665.952 1066.77 666.161C1066.62 666.371 1066.43 666.555 1066.19 666.715C1066.54 666.846 1066.81 667.034 1067.02 667.28C1067.22 667.526 1067.33 667.844 1067.33 668.233C1067.33 668.541 1067.27 668.817 1067.17 669.063C1067.07 669.309 1066.91 669.518 1066.7 669.69C1066.5 669.862 1066.23 669.996 1065.91 670.09C1065.59 670.18 1065.21 670.225 1064.77 670.225H1061.79V663.641ZM1062.92 669.321H1064.64C1064.94 669.321 1065.19 669.299 1065.38 669.254C1065.58 669.205 1065.74 669.135 1065.86 669.045C1065.98 668.955 1066.07 668.846 1066.11 668.719C1066.16 668.592 1066.19 668.448 1066.19 668.289C1066.19 668.129 1066.16 667.985 1066.11 667.858C1066.07 667.727 1065.98 667.618 1065.86 667.532C1065.74 667.442 1065.58 667.375 1065.38 667.33C1065.19 667.28 1064.94 667.256 1064.64 667.256H1062.92V669.321ZM1062.92 666.426H1064.63C1065.01 666.426 1065.31 666.35 1065.53 666.198C1065.75 666.047 1065.86 665.811 1065.86 665.491C1065.86 665.311 1065.83 665.161 1065.77 665.043C1065.71 664.92 1065.63 664.821 1065.52 664.748C1065.42 664.674 1065.3 664.623 1065.17 664.594C1065.05 664.561 1064.92 664.545 1064.78 664.545H1062.92V666.426Z" fill="white"/>
<path d="M1060.39 668.119C1060.34 668.406 1060.24 668.686 1060.09 668.961C1059.94 669.236 1059.74 669.482 1059.49 669.699C1059.25 669.916 1058.96 670.09 1058.62 670.221C1058.29 670.357 1057.92 670.424 1057.51 670.424C1057.07 670.424 1056.66 670.352 1056.28 670.209C1055.91 670.061 1055.59 669.842 1055.31 669.551C1055.04 669.256 1054.83 668.887 1054.67 668.445C1054.52 668.002 1054.44 667.481 1054.44 666.883C1054.44 666.481 1054.48 666.119 1054.57 665.795C1054.66 665.467 1054.78 665.176 1054.93 664.922C1055.08 664.664 1055.25 664.443 1055.45 664.258C1055.65 664.07 1055.85 663.916 1056.07 663.797C1056.29 663.674 1056.52 663.584 1056.75 663.527C1056.98 663.465 1057.2 663.434 1057.41 663.434C1057.86 663.434 1058.27 663.502 1058.65 663.637C1059.02 663.772 1059.34 663.979 1059.6 664.258C1059.88 664.533 1060.08 664.879 1060.23 665.297C1060.38 665.711 1060.46 666.199 1060.46 666.76V667.326H1055.65C1055.65 667.645 1055.69 667.936 1055.78 668.199C1055.87 668.457 1055.99 668.678 1056.15 668.863C1056.31 669.047 1056.5 669.191 1056.73 669.293C1056.96 669.391 1057.22 669.441 1057.5 669.441C1057.79 669.441 1058.04 669.4 1058.24 669.318C1058.44 669.236 1058.61 669.131 1058.74 669.004C1058.88 668.877 1058.99 668.736 1059.07 668.58C1059.16 668.424 1059.23 668.27 1059.29 668.119H1060.39ZM1059.32 666.422C1059.31 666.102 1059.26 665.818 1059.17 665.568C1059.09 665.318 1058.97 665.109 1058.81 664.94C1058.65 664.768 1058.46 664.639 1058.24 664.553C1058.02 664.463 1057.77 664.418 1057.5 664.418C1057.24 664.418 1057.01 664.469 1056.79 664.572C1056.57 664.67 1056.38 664.809 1056.22 664.99C1056.05 665.166 1055.92 665.377 1055.82 665.623C1055.73 665.865 1055.67 666.131 1055.65 666.422H1059.32ZM1055.87 661.258H1057.01V662.543H1055.87V661.258ZM1057.89 661.258H1059.02V662.543H1057.89V661.258Z" fill="white"/>
<path d="M1051.98 664.625H1049.46L1049.41 666.205C1049.39 667.004 1049.33 667.672 1049.23 668.209C1049.13 668.741 1048.99 669.17 1048.82 669.493C1048.65 669.817 1048.45 670.047 1048.21 670.182C1047.96 670.317 1047.69 670.385 1047.38 670.385C1047.26 670.385 1047.16 670.366 1047.08 670.33C1046.99 670.297 1046.93 670.262 1046.89 670.225V669.229C1047.04 669.291 1047.19 669.321 1047.31 669.321C1047.4 669.321 1047.48 669.307 1047.56 669.278C1047.64 669.25 1047.71 669.194 1047.78 669.112C1047.86 669.03 1047.92 668.916 1047.99 668.768C1048.05 668.616 1048.1 668.42 1048.15 668.178C1048.19 667.936 1048.23 667.643 1048.26 667.299C1048.29 666.955 1048.32 666.545 1048.33 666.069L1048.39 663.641H1053.11V670.225H1051.98V664.625Z" fill="white"/>
<path d="M1040.2 663.641H1041.33V668.688H1041.35L1044.59 663.641H1045.88V670.225H1044.75V665.178H1044.72L1041.49 670.225H1040.2V663.641Z" fill="white"/>
<path d="M1037.77 665.703C1037.77 665.285 1037.7 664.912 1037.58 664.584C1037.45 664.252 1037.26 663.971 1036.99 663.742C1036.74 663.512 1036.41 663.338 1036 663.219C1035.6 663.096 1035.13 663.035 1034.58 663.035V668.365C1035.13 668.365 1035.6 668.305 1036 668.186C1036.41 668.063 1036.74 667.889 1036.99 667.664C1037.26 667.434 1037.45 667.156 1037.58 666.828C1037.7 666.496 1037.77 666.121 1037.77 665.703ZM1033.37 669.397C1032.69 669.397 1032.08 669.32 1031.54 669.164C1031 669.004 1030.54 668.768 1030.16 668.457C1029.79 668.145 1029.5 667.76 1029.3 667.301C1029.1 666.838 1029 666.305 1029 665.703C1029 665.1 1029.1 664.569 1029.3 664.11C1029.5 663.647 1029.79 663.26 1030.16 662.949C1030.54 662.637 1031 662.403 1031.54 662.248C1032.08 662.088 1032.69 662.008 1033.37 662.008V661H1034.58V662.008C1035.26 662.008 1035.87 662.088 1036.42 662.248C1036.96 662.403 1037.42 662.637 1037.79 662.949C1038.17 663.26 1038.46 663.647 1038.66 664.11C1038.86 664.569 1038.97 665.1 1038.97 665.703C1038.97 666.305 1038.86 666.838 1038.66 667.301C1038.46 667.76 1038.17 668.145 1037.79 668.457C1037.42 668.768 1036.96 669.004 1036.42 669.164C1035.87 669.32 1035.26 669.397 1034.58 669.397V670.406H1033.37V669.397ZM1030.19 665.703C1030.19 666.121 1030.25 666.496 1030.38 666.828C1030.51 667.156 1030.7 667.434 1030.96 667.664C1031.22 667.889 1031.55 668.063 1031.95 668.186C1032.35 668.305 1032.82 668.365 1033.37 668.365V663.035C1032.82 663.035 1032.35 663.096 1031.95 663.219C1031.55 663.338 1031.22 663.512 1030.96 663.742C1030.7 663.971 1030.51 664.252 1030.38 664.584C1030.25 664.912 1030.19 665.285 1030.19 665.703Z" fill="white"/>
<path d="M1341.64 493.531H1341.64C1335.32 493.531 1330.2 498.652 1330.2 504.969V505.04C1330.2 511.357 1335.32 516.478 1341.64 516.478H1341.64C1347.96 516.478 1353.08 511.357 1353.08 505.04V504.969C1353.08 498.652 1347.96 493.531 1341.64 493.531Z" fill="#009FE3"/>
<path d="M1342.98 500.727H1345.88V508.385H1344.01V502.223H1343.98L1342.54 508.385H1340.73L1339.3 502.223H1339.26V508.385H1337.39V500.727H1340.39L1341.68 506.284H1341.71L1342.98 500.727Z" fill="white"/>
<path d="M1461.73 508.225H1460.59V505.619H1459.13C1458.87 505.619 1458.64 505.625 1458.45 505.637C1458.25 505.645 1458.09 505.682 1457.95 505.748C1457.82 505.813 1457.71 505.916 1457.63 506.055C1457.56 506.194 1457.51 506.393 1457.49 506.651L1457.44 507.358C1457.44 507.379 1457.44 507.42 1457.43 507.481C1457.43 507.543 1457.42 507.617 1457.41 507.703C1457.39 507.785 1457.38 507.873 1457.36 507.967C1457.34 508.061 1457.31 508.147 1457.28 508.225H1456.04C1456.06 508.188 1456.09 508.151 1456.12 508.115C1456.14 508.074 1456.17 508.018 1456.2 507.949C1456.22 507.879 1456.25 507.789 1456.27 507.678C1456.29 507.567 1456.32 507.426 1456.34 507.254L1456.41 506.412C1456.44 506.19 1456.46 506.01 1456.5 505.871C1456.53 505.731 1456.58 505.617 1456.64 505.526C1456.71 505.432 1456.79 505.356 1456.9 505.299C1457 505.237 1457.13 505.176 1457.28 505.114C1456.58 504.86 1456.23 504.34 1456.23 503.553C1456.23 503.356 1456.25 503.176 1456.3 503.012C1456.35 502.844 1456.41 502.694 1456.49 502.563C1456.57 502.432 1456.66 502.317 1456.76 502.219C1456.86 502.117 1456.97 502.032 1457.07 501.967C1457.2 501.885 1457.34 501.823 1457.49 501.782C1457.64 501.737 1457.79 501.705 1457.94 501.684C1458.1 501.664 1458.25 501.651 1458.4 501.647C1458.54 501.643 1458.68 501.641 1458.8 501.641H1461.73V508.225ZM1460.59 502.637H1458.87C1458.72 502.637 1458.6 502.639 1458.49 502.643C1458.38 502.643 1458.29 502.647 1458.21 502.655C1458.13 502.664 1458.06 502.678 1457.99 502.698C1457.93 502.719 1457.86 502.748 1457.79 502.785C1457.64 502.867 1457.53 502.987 1457.46 503.147C1457.38 503.307 1457.35 503.477 1457.35 503.658C1457.35 503.834 1457.37 503.983 1457.43 504.106C1457.48 504.225 1457.55 504.323 1457.63 504.401C1457.72 504.479 1457.82 504.541 1457.93 504.586C1458.04 504.627 1458.15 504.658 1458.26 504.678C1458.38 504.694 1458.49 504.705 1458.59 504.709C1458.7 504.713 1458.79 504.715 1458.87 504.715H1460.59V502.637Z" fill="white"/>
<path d="M1449.35 503.613C1449.37 503.212 1449.44 502.874 1449.58 502.6C1449.72 502.321 1449.91 502.095 1450.15 501.923C1450.38 501.75 1450.66 501.629 1450.99 501.555C1451.32 501.477 1451.67 501.438 1452.06 501.438C1452.38 501.438 1452.69 501.47 1452.99 501.535C1453.29 501.601 1453.56 501.707 1453.79 501.855C1454.03 501.998 1454.21 502.188 1454.35 502.422C1454.49 502.651 1454.57 502.932 1454.57 503.264V507.094C1454.57 507.2 1454.6 507.293 1454.65 507.37C1454.71 507.444 1454.8 507.48 1454.93 507.48C1454.99 507.48 1455.05 507.477 1455.11 507.469C1455.17 507.456 1455.23 507.444 1455.3 507.432V508.212C1455.2 508.236 1455.11 508.26 1455.02 508.28C1454.93 508.301 1454.82 508.311 1454.69 508.311C1454.49 508.311 1454.32 508.295 1454.18 508.262C1454.04 508.229 1453.92 508.176 1453.82 508.102C1453.73 508.024 1453.65 507.926 1453.6 507.807C1453.55 507.684 1453.51 507.534 1453.5 507.358C1453.36 507.51 1453.21 507.65 1453.05 507.781C1452.9 507.908 1452.72 508.022 1452.53 508.12C1452.34 508.215 1452.12 508.287 1451.89 508.341C1451.65 508.398 1451.38 508.427 1451.08 508.427C1450.83 508.427 1450.58 508.387 1450.34 508.305C1450.1 508.223 1449.88 508.101 1449.69 507.941C1449.5 507.781 1449.35 507.586 1449.24 507.352C1449.12 507.114 1449.06 506.839 1449.06 506.527C1449.06 506.187 1449.12 505.894 1449.24 505.648C1449.35 505.398 1449.5 505.191 1449.69 505.027C1449.87 504.859 1450.08 504.731 1450.32 504.641C1450.56 504.551 1450.8 504.49 1451.04 504.462L1452.89 504.234C1453.07 504.214 1453.21 504.146 1453.31 504.031C1453.41 503.912 1453.46 503.724 1453.46 503.466C1453.46 503.068 1453.33 502.784 1453.07 502.612C1452.81 502.436 1452.44 502.348 1451.95 502.348C1451.45 502.348 1451.07 502.454 1450.83 502.667C1450.58 502.877 1450.44 503.191 1450.41 503.613H1449.35ZM1453.44 504.874C1453.35 504.94 1453.23 504.994 1453.1 505.039C1452.97 505.08 1452.82 505.116 1452.66 505.145C1452.5 505.174 1452.33 505.2 1452.15 505.225C1451.97 505.245 1451.79 505.268 1451.61 505.293C1451.4 505.321 1451.22 505.361 1451.04 505.414C1450.87 505.468 1450.72 505.538 1450.6 505.624C1450.47 505.711 1450.37 505.814 1450.3 505.938C1450.23 506.056 1450.2 506.198 1450.2 506.362C1450.2 506.551 1450.22 506.716 1450.28 506.859C1450.34 507.003 1450.43 507.124 1450.53 507.223C1450.63 507.321 1450.76 507.395 1450.91 507.444C1451.06 507.493 1451.22 507.518 1451.39 507.518C1451.51 507.518 1451.63 507.505 1451.78 507.48C1451.92 507.451 1452.07 507.411 1452.22 507.358C1452.37 507.305 1452.52 507.237 1452.66 507.155C1452.81 507.069 1452.94 506.967 1453.05 506.848C1453.17 506.729 1453.26 506.593 1453.33 506.441C1453.4 506.289 1453.44 506.12 1453.44 505.932V504.874Z" fill="white"/>
<path d="M1442.47 501.641H1443.6V504.826L1446.92 501.641H1448.41L1445.31 504.549L1448.46 508.225H1447L1444.43 505.237L1443.6 505.932V508.225H1442.47V501.641Z" fill="white"/>
<path d="M1441.35 505.906C1441.33 506.066 1441.3 506.241 1441.25 506.43C1441.21 506.618 1441.14 506.807 1441.05 506.995C1440.96 507.18 1440.84 507.358 1440.7 507.53C1440.56 507.702 1440.39 507.856 1440.18 507.991C1439.98 508.122 1439.74 508.227 1439.47 508.305C1439.19 508.387 1438.88 508.427 1438.53 508.427C1438.33 508.427 1438.13 508.403 1437.92 508.354C1437.71 508.309 1437.5 508.231 1437.29 508.12C1437.09 508.01 1436.9 507.867 1436.71 507.695C1436.53 507.519 1436.37 507.302 1436.23 507.044C1436.1 506.785 1435.99 506.487 1435.91 506.147C1435.83 505.803 1435.79 505.408 1435.79 504.966C1435.79 504.421 1435.86 503.931 1436.02 503.496C1436.17 503.058 1436.38 502.687 1436.64 502.384C1436.9 502.08 1437.21 501.848 1437.55 501.684C1437.9 501.52 1438.26 501.438 1438.64 501.438C1438.99 501.438 1439.29 501.474 1439.55 501.548C1439.82 501.621 1440.05 501.721 1440.25 501.844C1440.45 501.967 1440.61 502.109 1440.75 502.273C1440.88 502.433 1440.99 502.604 1441.07 502.784C1441.16 502.961 1441.22 503.14 1441.26 503.324C1441.31 503.509 1441.34 503.686 1441.35 503.854H1440.29C1440.23 503.407 1440.08 503.056 1439.82 502.802C1439.57 502.548 1439.22 502.422 1438.77 502.422C1438.46 502.422 1438.18 502.485 1437.95 502.612C1437.72 502.739 1437.53 502.917 1437.37 503.147C1437.22 503.372 1437.1 503.646 1437.03 503.97C1436.95 504.289 1436.92 504.642 1436.92 505.027C1436.92 505.462 1436.96 505.837 1437.04 506.152C1437.12 506.464 1437.24 506.722 1437.39 506.927C1437.54 507.128 1437.73 507.277 1437.94 507.376C1438.16 507.47 1438.41 507.518 1438.69 507.518C1438.89 507.518 1439.08 507.483 1439.25 507.413C1439.43 507.34 1439.59 507.235 1439.73 507.1C1439.87 506.961 1439.98 506.79 1440.08 506.59C1440.18 506.389 1440.25 506.16 1440.29 505.906H1441.35Z" fill="white"/>
<path d="M1429.28 501.641H1432.08C1432.88 501.641 1433.48 501.791 1433.88 502.09C1434.28 502.389 1434.48 502.823 1434.48 503.393C1434.48 503.696 1434.41 503.953 1434.26 504.162C1434.11 504.371 1433.92 504.555 1433.68 504.715C1434.03 504.846 1434.3 505.035 1434.51 505.28C1434.71 505.526 1434.81 505.844 1434.81 506.233C1434.81 506.541 1434.76 506.817 1434.66 507.063C1434.56 507.309 1434.4 507.518 1434.19 507.69C1433.98 507.862 1433.72 507.996 1433.39 508.09C1433.07 508.18 1432.7 508.225 1432.26 508.225H1429.28V501.641ZM1430.41 507.321H1432.13C1432.43 507.321 1432.68 507.299 1432.87 507.254C1433.07 507.205 1433.23 507.135 1433.35 507.045C1433.47 506.955 1433.55 506.846 1433.6 506.719C1433.65 506.592 1433.68 506.449 1433.68 506.289C1433.68 506.129 1433.65 505.985 1433.6 505.858C1433.55 505.727 1433.47 505.619 1433.35 505.533C1433.23 505.442 1433.07 505.375 1432.87 505.33C1432.68 505.28 1432.43 505.256 1432.13 505.256H1430.41V507.321ZM1430.41 504.426H1432.12C1432.5 504.426 1432.8 504.35 1433.02 504.198C1433.24 504.047 1433.35 503.811 1433.35 503.492C1433.35 503.311 1433.32 503.162 1433.26 503.043C1433.2 502.92 1433.12 502.821 1433.01 502.748C1432.91 502.674 1432.79 502.623 1432.66 502.594C1432.54 502.561 1432.4 502.545 1432.27 502.545H1430.41V504.426Z" fill="white"/>
<path d="M1426.87 504.923C1426.87 504.558 1426.82 504.225 1426.74 503.922C1426.66 503.614 1426.54 503.35 1426.37 503.129C1426.21 502.907 1426.01 502.735 1425.77 502.612C1425.53 502.485 1425.25 502.422 1424.94 502.422C1424.62 502.422 1424.34 502.485 1424.11 502.612C1423.87 502.735 1423.67 502.907 1423.5 503.129C1423.34 503.35 1423.22 503.614 1423.13 503.922C1423.05 504.225 1423.01 504.558 1423.01 504.923C1423.01 505.292 1423.05 505.633 1423.13 505.944C1423.22 506.252 1423.34 506.516 1423.5 506.737C1423.67 506.959 1423.87 507.132 1424.11 507.259C1424.34 507.382 1424.62 507.444 1424.94 507.444C1425.25 507.444 1425.53 507.382 1425.77 507.259C1426.01 507.132 1426.21 506.959 1426.37 506.737C1426.54 506.516 1426.66 506.252 1426.74 505.944C1426.82 505.633 1426.87 505.292 1426.87 504.923ZM1428 504.923C1428 505.464 1427.93 505.952 1427.79 506.387C1427.65 506.817 1427.45 507.184 1427.19 507.487C1426.92 507.79 1426.6 508.023 1426.22 508.188C1425.84 508.347 1425.41 508.427 1424.94 508.427C1424.46 508.427 1424.03 508.347 1423.65 508.188C1423.27 508.023 1422.95 507.79 1422.69 507.487C1422.43 507.184 1422.23 506.817 1422.09 506.387C1421.95 505.952 1421.88 505.464 1421.88 504.923C1421.88 504.39 1421.95 503.909 1422.09 503.479C1422.23 503.049 1422.43 502.682 1422.69 502.379C1422.95 502.075 1423.27 501.844 1423.65 501.684C1424.03 501.52 1424.46 501.438 1424.94 501.438C1425.41 501.438 1425.84 501.52 1426.22 501.684C1426.6 501.844 1426.92 502.075 1427.19 502.379C1427.45 502.682 1427.65 503.049 1427.79 503.479C1427.93 503.909 1428 504.39 1428 504.923Z" fill="white"/>
<path d="M1415.26 501.641H1416.39V504.297H1419.46V501.641H1420.6V508.225H1419.46V505.28H1416.39V508.225H1415.26V501.641Z" fill="white"/>
<path d="M1412.85 504.923C1412.85 504.558 1412.81 504.225 1412.73 503.922C1412.64 503.614 1412.52 503.35 1412.36 503.129C1412.19 502.907 1411.99 502.735 1411.75 502.612C1411.51 502.485 1411.23 502.422 1410.92 502.422C1410.6 502.422 1410.33 502.485 1410.09 502.612C1409.85 502.735 1409.65 502.907 1409.49 503.129C1409.32 503.35 1409.2 503.614 1409.12 503.922C1409.04 504.225 1408.99 504.558 1408.99 504.923C1408.99 505.292 1409.04 505.633 1409.12 505.944C1409.2 506.252 1409.32 506.516 1409.49 506.737C1409.65 506.959 1409.85 507.132 1410.09 507.259C1410.33 507.382 1410.6 507.444 1410.92 507.444C1411.23 507.444 1411.51 507.382 1411.75 507.259C1411.99 507.132 1412.19 506.959 1412.36 506.737C1412.52 506.516 1412.64 506.252 1412.73 505.944C1412.81 505.633 1412.85 505.292 1412.85 504.923ZM1413.98 504.923C1413.98 505.464 1413.91 505.952 1413.77 506.387C1413.63 506.817 1413.43 507.184 1413.17 507.487C1412.91 507.79 1412.58 508.023 1412.2 508.188C1411.83 508.347 1411.4 508.427 1410.92 508.427C1410.44 508.427 1410.01 508.347 1409.63 508.188C1409.26 508.023 1408.94 507.79 1408.67 507.487C1408.41 507.184 1408.21 506.817 1408.07 506.387C1407.93 505.952 1407.86 505.464 1407.86 504.923C1407.86 504.39 1407.93 503.909 1408.07 503.479C1408.21 503.049 1408.41 502.682 1408.67 502.379C1408.94 502.075 1409.26 501.844 1409.63 501.684C1410.01 501.52 1410.44 501.438 1410.92 501.438C1411.4 501.438 1411.83 501.52 1412.2 501.684C1412.58 501.844 1412.91 502.075 1413.17 502.379C1413.43 502.682 1413.63 503.049 1413.77 503.479C1413.91 503.909 1413.98 504.39 1413.98 504.923Z" fill="white"/>
<path d="M1400.9 501.641H1402.03V506.688H1402.05L1405.29 501.641H1406.58V508.225H1405.45V503.178H1405.42L1402.2 508.225H1400.9V501.641Z" fill="white"/>
<path d="M1396.36 502.625H1394.09V501.641H1399.76V502.625H1397.49V508.225H1396.36V502.625Z" fill="white"/>
<path d="M1387.58 503.613C1387.59 503.212 1387.67 502.874 1387.81 502.6C1387.95 502.321 1388.14 502.095 1388.37 501.923C1388.61 501.75 1388.89 501.629 1389.22 501.555C1389.55 501.477 1389.9 501.438 1390.29 501.438C1390.61 501.438 1390.92 501.47 1391.22 501.535C1391.52 501.601 1391.79 501.707 1392.02 501.855C1392.25 501.998 1392.44 502.188 1392.58 502.422C1392.72 502.651 1392.8 502.932 1392.8 503.264V507.094C1392.8 507.2 1392.82 507.293 1392.88 507.37C1392.94 507.444 1393.03 507.48 1393.16 507.48C1393.22 507.48 1393.27 507.477 1393.34 507.469C1393.4 507.456 1393.46 507.444 1393.53 507.432V508.212C1393.43 508.236 1393.34 508.26 1393.24 508.28C1393.15 508.301 1393.05 508.311 1392.92 508.311C1392.72 508.311 1392.55 508.295 1392.41 508.262C1392.27 508.229 1392.15 508.176 1392.05 508.102C1391.96 508.024 1391.88 507.926 1391.83 507.807C1391.78 507.684 1391.74 507.534 1391.73 507.358C1391.59 507.51 1391.44 507.65 1391.28 507.781C1391.13 507.908 1390.95 508.022 1390.76 508.12C1390.57 508.215 1390.35 508.287 1390.11 508.341C1389.88 508.398 1389.61 508.427 1389.31 508.427C1389.06 508.427 1388.81 508.387 1388.57 508.305C1388.33 508.223 1388.11 508.101 1387.92 507.941C1387.73 507.781 1387.58 507.586 1387.47 507.352C1387.35 507.114 1387.29 506.839 1387.29 506.527C1387.29 506.187 1387.35 505.894 1387.47 505.648C1387.58 505.398 1387.73 505.191 1387.91 505.027C1388.1 504.859 1388.31 504.731 1388.55 504.641C1388.78 504.551 1389.03 504.49 1389.27 504.462L1391.12 504.234C1391.3 504.214 1391.44 504.146 1391.53 504.031C1391.64 503.912 1391.69 503.724 1391.69 503.466C1391.69 503.068 1391.56 502.784 1391.3 502.612C1391.04 502.436 1390.66 502.348 1390.18 502.348C1389.68 502.348 1389.3 502.454 1389.06 502.667C1388.81 502.877 1388.67 503.191 1388.64 503.613H1387.58ZM1391.66 504.874C1391.57 504.94 1391.46 504.994 1391.33 505.039C1391.19 505.08 1391.05 505.116 1390.89 505.145C1390.73 505.174 1390.56 505.2 1390.38 505.225C1390.2 505.245 1390.02 505.268 1389.84 505.293C1389.63 505.321 1389.44 505.361 1389.27 505.414C1389.1 505.468 1388.95 505.538 1388.82 505.624C1388.7 505.711 1388.6 505.814 1388.53 505.938C1388.46 506.056 1388.42 506.198 1388.42 506.362C1388.42 506.551 1388.45 506.716 1388.51 506.859C1388.57 507.003 1388.65 507.124 1388.76 507.223C1388.86 507.321 1388.99 507.395 1389.14 507.444C1389.28 507.493 1389.45 507.518 1389.62 507.518C1389.73 507.518 1389.86 507.505 1390 507.48C1390.15 507.451 1390.3 507.411 1390.45 507.358C1390.6 507.305 1390.75 507.237 1390.89 507.155C1391.04 507.069 1391.17 506.967 1391.28 506.848C1391.4 506.729 1391.49 506.593 1391.56 506.441C1391.63 506.289 1391.66 506.12 1391.66 505.932V504.874Z" fill="white"/>
<path d="M1380.52 501.641H1381.66V502.544H1381.68C1381.75 502.392 1381.85 502.248 1381.96 502.113C1382.07 501.978 1382.21 501.862 1382.36 501.764C1382.52 501.661 1382.7 501.58 1382.91 501.523C1383.12 501.466 1383.36 501.438 1383.62 501.438C1383.98 501.438 1384.31 501.506 1384.64 501.641C1384.96 501.776 1385.25 501.979 1385.5 502.249C1385.75 502.52 1385.95 502.86 1386.09 503.27C1386.24 503.676 1386.32 504.149 1386.32 504.69C1386.32 505.366 1386.25 505.942 1386.11 506.418C1385.97 506.889 1385.78 507.274 1385.52 507.573C1385.27 507.872 1384.97 508.09 1384.61 508.225C1384.26 508.36 1383.86 508.427 1383.42 508.427C1383.2 508.427 1383 508.398 1382.81 508.341C1382.62 508.283 1382.45 508.211 1382.3 508.12C1382.15 508.026 1382.03 507.924 1381.92 507.812C1381.81 507.698 1381.73 507.587 1381.68 507.48H1381.66V510.819H1380.52V501.641ZM1381.63 504.966C1381.63 505.322 1381.67 505.653 1381.74 505.956C1381.81 506.256 1381.91 506.516 1382.06 506.737C1382.2 506.959 1382.39 507.132 1382.6 507.259C1382.82 507.382 1383.08 507.444 1383.38 507.444C1383.69 507.444 1383.96 507.382 1384.19 507.259C1384.42 507.132 1384.61 506.959 1384.75 506.737C1384.9 506.516 1385.01 506.256 1385.08 505.956C1385.15 505.653 1385.18 505.322 1385.18 504.966C1385.18 504.593 1385.15 504.252 1385.08 503.94C1385.01 503.629 1384.9 503.359 1384.75 503.134C1384.61 502.908 1384.42 502.735 1384.19 502.612C1383.96 502.485 1383.69 502.422 1383.38 502.422C1383.08 502.422 1382.82 502.485 1382.6 502.612C1382.39 502.735 1382.2 502.908 1382.06 503.134C1381.91 503.359 1381.81 503.629 1381.74 503.94C1381.67 504.252 1381.63 504.593 1381.63 504.966Z" fill="white"/>
<path d="M1375.51 501.641H1379.6V502.625H1376.64V508.225H1375.51V501.641Z" fill="white"/>
<path d="M1368.49 503.613C1368.5 503.212 1368.58 502.874 1368.72 502.6C1368.85 502.321 1369.04 502.095 1369.28 501.923C1369.52 501.75 1369.8 501.629 1370.12 501.555C1370.45 501.477 1370.81 501.438 1371.19 501.438C1371.51 501.438 1371.82 501.47 1372.12 501.535C1372.42 501.601 1372.69 501.707 1372.93 501.855C1373.16 501.998 1373.35 502.188 1373.49 502.422C1373.63 502.651 1373.7 502.932 1373.7 503.264V507.094C1373.7 507.2 1373.73 507.293 1373.79 507.37C1373.84 507.444 1373.94 507.48 1374.06 507.48C1374.12 507.48 1374.18 507.477 1374.24 507.469C1374.3 507.456 1374.37 507.444 1374.43 507.432V508.212C1374.34 508.236 1374.24 508.26 1374.15 508.28C1374.06 508.301 1373.95 508.311 1373.82 508.311C1373.63 508.311 1373.46 508.295 1373.31 508.262C1373.17 508.229 1373.06 508.176 1372.96 508.102C1372.86 508.024 1372.79 507.926 1372.74 507.807C1372.68 507.684 1372.65 507.534 1372.63 507.358C1372.49 507.51 1372.34 507.65 1372.19 507.781C1372.03 507.908 1371.86 508.022 1371.67 508.12C1371.47 508.215 1371.26 508.287 1371.02 508.341C1370.78 508.398 1370.51 508.427 1370.22 508.427C1369.96 508.427 1369.71 508.387 1369.47 508.305C1369.23 508.223 1369.02 508.101 1368.83 507.941C1368.64 507.781 1368.49 507.586 1368.37 507.352C1368.26 507.114 1368.2 506.839 1368.2 506.527C1368.2 506.187 1368.26 505.894 1368.37 505.648C1368.49 505.398 1368.64 505.191 1368.82 505.027C1369 504.859 1369.22 504.731 1369.45 504.641C1369.69 504.551 1369.93 504.49 1370.18 504.462L1372.03 504.234C1372.21 504.214 1372.34 504.146 1372.44 504.031C1372.54 503.912 1372.59 503.724 1372.59 503.466C1372.59 503.068 1372.46 502.784 1372.2 502.612C1371.94 502.436 1371.57 502.348 1371.08 502.348C1370.58 502.348 1370.21 502.454 1369.96 502.667C1369.72 502.877 1369.58 503.191 1369.55 503.613H1368.49ZM1372.57 504.874C1372.48 504.94 1372.37 504.994 1372.23 505.039C1372.1 505.08 1371.96 505.116 1371.8 505.145C1371.64 505.174 1371.47 505.2 1371.29 505.225C1371.1 505.245 1370.92 505.268 1370.74 505.293C1370.54 505.321 1370.35 505.361 1370.18 505.414C1370.01 505.468 1369.86 505.538 1369.73 505.624C1369.6 505.711 1369.5 505.814 1369.43 505.938C1369.37 506.056 1369.33 506.198 1369.33 506.362C1369.33 506.551 1369.36 506.716 1369.42 506.859C1369.48 507.003 1369.56 507.124 1369.66 507.223C1369.77 507.321 1369.9 507.395 1370.04 507.444C1370.19 507.493 1370.35 507.518 1370.53 507.518C1370.64 507.518 1370.77 507.505 1370.91 507.48C1371.05 507.451 1371.2 507.411 1371.35 507.358C1371.5 507.305 1371.65 507.237 1371.8 507.155C1371.94 507.069 1372.07 506.967 1372.19 506.848C1372.3 506.729 1372.4 506.593 1372.47 506.441C1372.54 506.289 1372.57 506.12 1372.57 505.932V504.874Z" fill="white"/>
<path d="M1360.27 499.188H1366.45V500.245H1361.47V502.913H1363.99C1364.52 502.913 1364.98 502.975 1365.37 503.098C1365.76 503.221 1366.08 503.396 1366.34 503.626C1366.6 503.855 1366.79 504.134 1366.91 504.462C1367.04 504.789 1367.1 505.159 1367.1 505.569C1367.1 505.971 1367.04 506.336 1366.91 506.663C1366.79 506.987 1366.6 507.266 1366.35 507.5C1366.11 507.729 1365.81 507.907 1365.46 508.034C1365.1 508.161 1364.7 508.225 1364.25 508.225H1360.27V499.188ZM1361.47 507.168H1364.09C1364.33 507.168 1364.56 507.14 1364.77 507.087C1364.98 507.033 1365.17 506.946 1365.32 506.823C1365.48 506.696 1365.6 506.532 1365.68 506.331C1365.77 506.127 1365.82 505.872 1365.82 505.569C1365.82 505.27 1365.77 505.017 1365.68 504.812C1365.59 504.608 1365.46 504.443 1365.28 504.32C1365.11 504.193 1364.9 504.104 1364.66 504.051C1364.41 503.997 1364.13 503.97 1363.82 503.97H1361.47V507.168Z" fill="white"/>
<path d="M1227.22 101.181L1226.17 101.144L1226.25 98.7254L1224.9 98.6781C1224.66 98.6696 1224.44 98.668 1224.26 98.673C1224.08 98.6744 1223.93 98.7033 1223.8 98.7598C1223.67 98.8163 1223.57 98.9078 1223.49 99.0346C1223.42 99.1615 1223.37 99.3445 1223.34 99.5835L1223.27 100.238C1223.27 100.257 1223.26 100.295 1223.26 100.352C1223.25 100.409 1223.24 100.477 1223.23 100.556C1223.22 100.632 1223.2 100.713 1223.17 100.8C1223.15 100.887 1223.13 100.966 1223.1 101.037L1221.94 100.997C1221.97 100.963 1221.99 100.93 1222.02 100.897C1222.05 100.86 1222.07 100.809 1222.1 100.745C1222.13 100.681 1222.15 100.599 1222.17 100.497C1222.2 100.395 1222.23 100.264 1222.25 100.105L1222.35 99.3258C1222.38 99.1212 1222.41 98.9548 1222.44 98.8266C1222.48 98.6985 1222.53 98.5936 1222.59 98.5119C1222.66 98.4265 1222.74 98.3589 1222.83 98.309C1222.93 98.2552 1223.05 98.2024 1223.2 98.1504C1222.55 97.8917 1222.24 97.3973 1222.27 96.667C1222.27 96.4845 1222.3 96.318 1222.35 96.1675C1222.41 96.0131 1222.47 95.8763 1222.55 95.7571C1222.63 95.638 1222.71 95.5346 1222.81 95.4465C1222.91 95.3547 1223 95.2801 1223.1 95.2225C1223.22 95.1506 1223.35 95.098 1223.5 95.0649C1223.64 95.028 1223.78 95.0025 1223.92 94.9884C1224.07 94.9744 1224.21 94.9678 1224.34 94.9688C1224.48 94.9698 1224.61 94.9724 1224.72 94.9763L1227.44 95.0711L1227.22 101.181ZM1226.35 95.9585L1224.75 95.9026C1224.61 95.8979 1224.5 95.8958 1224.4 95.8961C1224.3 95.8926 1224.21 95.8933 1224.13 95.8982C1224.06 95.9033 1223.99 95.9143 1223.93 95.9312C1223.87 95.9481 1223.81 95.9725 1223.74 96.0045C1223.61 96.0759 1223.5 96.1845 1223.42 96.3303C1223.35 96.4763 1223.31 96.6329 1223.3 96.8003C1223.3 96.9638 1223.32 97.1035 1223.36 97.2193C1223.41 97.3314 1223.47 97.4249 1223.55 97.4999C1223.63 97.5751 1223.72 97.6354 1223.82 97.6807C1223.92 97.7223 1224.02 97.7544 1224.12 97.777C1224.23 97.7959 1224.33 97.809 1224.43 97.8163C1224.53 97.8235 1224.61 97.8284 1224.68 97.8309L1226.28 97.8867L1226.35 95.9585Z" fill="white"/>
<path d="M1215.89 96.5054C1215.91 96.1331 1215.99 95.8217 1216.13 95.5714C1216.27 95.3173 1216.45 95.1142 1216.68 94.9622C1216.9 94.8102 1217.17 94.7052 1217.47 94.6472C1217.78 94.5856 1218.11 94.561 1218.47 94.5735C1218.77 94.5838 1219.05 94.6243 1219.33 94.6948C1219.61 94.7655 1219.85 94.8731 1220.06 95.0176C1220.28 95.1583 1220.44 95.3393 1220.56 95.5606C1220.69 95.7782 1220.75 96.0411 1220.74 96.3491L1220.61 99.9034C1220.61 100.002 1220.63 100.089 1220.68 100.163C1220.73 100.233 1220.82 100.27 1220.94 100.274C1220.99 100.276 1221.05 100.274 1221.1 100.269C1221.16 100.259 1221.22 100.25 1221.28 100.241L1221.26 100.965C1221.17 100.985 1221.08 101.003 1220.99 101.019C1220.91 101.035 1220.81 101.041 1220.69 101.037C1220.51 101.031 1220.35 101.01 1220.22 100.975C1220.09 100.94 1219.98 100.886 1219.89 100.815C1219.81 100.74 1219.74 100.646 1219.69 100.534C1219.65 100.418 1219.62 100.278 1219.61 100.114C1219.48 100.25 1219.34 100.377 1219.19 100.493C1219.04 100.606 1218.87 100.705 1218.69 100.79C1218.51 100.871 1218.31 100.933 1218.09 100.975C1217.86 101.02 1217.61 101.038 1217.34 101.028C1217.1 101.02 1216.87 100.974 1216.65 100.89C1216.43 100.806 1216.24 100.687 1216.06 100.533C1215.89 100.378 1215.76 100.191 1215.66 99.9702C1215.56 99.7459 1215.52 99.4892 1215.53 99.2002C1215.54 98.8845 1215.6 98.6144 1215.71 98.39C1215.83 98.1617 1215.97 97.9744 1216.15 97.8283C1216.33 97.6783 1216.53 97.5654 1216.75 97.4894C1216.97 97.4134 1217.2 97.3661 1217.43 97.3475L1219.15 97.1963C1219.32 97.183 1219.45 97.1247 1219.54 97.0214C1219.64 96.9144 1219.7 96.7412 1219.7 96.5015C1219.72 96.1326 1219.6 95.864 1219.37 95.6958C1219.13 95.5239 1218.79 95.43 1218.34 95.4142C1217.87 95.398 1217.52 95.4848 1217.29 95.6746C1217.05 95.8606 1216.91 96.149 1216.87 96.5396L1215.89 96.5054ZM1219.64 97.8072C1219.55 97.8651 1219.44 97.9128 1219.32 97.9503C1219.19 97.9841 1219.06 98.0117 1218.91 98.0331C1218.76 98.0546 1218.6 98.0738 1218.43 98.0907C1218.26 98.1039 1218.1 98.119 1217.93 98.136C1217.74 98.1559 1217.56 98.1879 1217.4 98.2317C1217.24 98.2756 1217.1 98.3354 1216.98 98.4112C1216.85 98.4869 1216.76 98.5807 1216.69 98.6926C1216.62 98.8006 1216.59 98.9307 1216.58 99.0828C1216.57 99.2578 1216.6 99.4127 1216.64 99.5477C1216.7 99.6828 1216.77 99.7977 1216.86 99.8923C1216.96 99.987 1217.07 100.06 1217.21 100.11C1217.34 100.16 1217.49 100.188 1217.66 100.194C1217.76 100.198 1217.88 100.19 1218.01 100.172C1218.14 100.15 1218.28 100.117 1218.43 100.073C1218.57 100.028 1218.71 99.9701 1218.84 99.8986C1218.98 99.8236 1219.11 99.7327 1219.22 99.6261C1219.33 99.5196 1219.42 99.397 1219.49 99.2586C1219.56 99.1201 1219.59 98.9634 1219.6 98.7885L1219.64 97.8072Z" fill="white"/>
<path d="M1209.56 94.4453L1210.61 94.4819L1210.51 97.4371L1213.7 94.5897L1215.07 94.6377L1212.11 97.236L1214.91 100.749L1213.55 100.702L1211.27 97.8462L1210.47 98.464L1210.4 100.592L1209.35 100.555L1209.56 94.4453Z" fill="white"/>
<path d="M1208.39 98.3695C1208.36 98.5173 1208.33 98.6779 1208.28 98.8512C1208.23 99.0247 1208.16 99.1975 1208.07 99.3695C1207.98 99.5378 1207.87 99.6994 1207.73 99.8545C1207.59 100.01 1207.43 100.147 1207.23 100.266C1207.04 100.381 1206.82 100.47 1206.56 100.533C1206.3 100.601 1206.01 100.628 1205.69 100.617C1205.51 100.611 1205.32 100.581 1205.12 100.529C1204.93 100.48 1204.73 100.401 1204.55 100.292C1204.37 100.183 1204.19 100.045 1204.03 99.8794C1203.86 99.7101 1203.72 99.5033 1203.6 99.2592C1203.48 99.0152 1203.39 98.734 1203.33 98.4157C1203.26 98.0936 1203.24 97.7271 1203.25 97.3163C1203.27 96.8105 1203.36 96.3585 1203.52 95.9604C1203.68 95.5585 1203.88 95.221 1204.13 94.9479C1204.38 94.675 1204.67 94.468 1205 94.327C1205.33 94.1862 1205.67 94.122 1206.02 94.1343C1206.34 94.1455 1206.62 94.1895 1206.86 94.2665C1207.11 94.3436 1207.32 94.4424 1207.5 94.5628C1207.67 94.6833 1207.82 94.8218 1207.94 94.9783C1208.06 95.131 1208.16 95.2924 1208.23 95.4624C1208.3 95.6287 1208.36 95.7981 1208.39 95.9706C1208.43 96.1432 1208.45 96.3077 1208.45 96.464L1207.47 96.4298C1207.43 96.0133 1207.3 95.6831 1207.07 95.4391C1206.85 95.1952 1206.52 95.0658 1206.1 95.0511C1205.81 95.041 1205.56 95.0911 1205.34 95.2015C1205.12 95.3119 1204.94 95.4711 1204.78 95.6791C1204.64 95.8833 1204.52 96.1344 1204.44 96.4324C1204.36 96.7266 1204.31 97.0525 1204.3 97.41C1204.29 97.8132 1204.31 98.1625 1204.38 98.458C1204.44 98.7498 1204.54 98.9932 1204.68 99.1882C1204.81 99.3795 1204.98 99.5243 1205.18 99.6226C1205.38 99.7173 1205.61 99.7691 1205.87 99.7782C1206.05 99.7845 1206.23 99.7582 1206.39 99.6993C1206.56 99.6365 1206.71 99.5447 1206.84 99.4237C1206.97 99.2989 1207.09 99.1449 1207.19 98.9617C1207.29 98.7785 1207.36 98.5697 1207.4 98.3352L1208.39 98.3695Z" fill="white"/>
<path d="M1201.52 100.286L1196.79 100.121L1196.74 101.616L1195.76 101.582L1195.84 99.1741L1196.65 99.2021C1196.83 98.7972 1196.98 98.3835 1197.09 97.961C1197.2 97.5347 1197.3 97.1057 1197.36 96.674C1197.43 96.2385 1197.48 95.8003 1197.51 95.3597C1197.54 94.919 1197.57 94.4762 1197.58 94.0312L1201.85 94.1802L1201.67 99.3775L1202.53 99.4075L1202.45 101.815L1201.46 101.781L1201.52 100.286ZM1200.62 99.3409L1200.77 95.0564L1198.55 94.979C1198.52 95.3242 1198.47 95.6788 1198.43 96.0429C1198.39 96.4071 1198.34 96.7728 1198.28 97.14C1198.22 97.5035 1198.14 97.8626 1198.05 98.2174C1197.96 98.5722 1197.85 98.9129 1197.71 99.2394L1200.62 99.3409Z" fill="white"/>
<path d="M1194.29 96.9637C1194.3 96.6252 1194.28 96.3139 1194.21 96.0298C1194.14 95.7419 1194.04 95.4926 1193.89 95.2819C1193.75 95.0712 1193.57 94.9049 1193.35 94.7829C1193.13 94.6573 1192.87 94.5894 1192.58 94.5792C1192.29 94.5689 1192.03 94.6189 1191.81 94.7291C1191.58 94.8355 1191.39 94.9888 1191.23 95.1888C1191.07 95.3889 1190.95 95.6302 1190.86 95.9128C1190.78 96.1916 1190.73 96.5003 1190.72 96.8388C1190.7 97.1811 1190.73 97.4981 1190.8 97.7898C1190.86 98.0777 1190.97 98.327 1191.11 98.5377C1191.26 98.7484 1191.44 98.9165 1191.65 99.0421C1191.87 99.1639 1192.13 99.2299 1192.42 99.2402C1192.71 99.2504 1192.97 99.2023 1193.2 99.0959C1193.42 98.9858 1193.62 98.8308 1193.78 98.6307C1193.94 98.4306 1194.06 98.1893 1194.14 97.9067C1194.23 97.6203 1194.28 97.306 1194.29 96.9637ZM1195.34 97.0003C1195.32 97.5024 1195.24 97.9527 1195.1 98.3513C1194.96 98.7462 1194.76 99.0801 1194.51 99.353C1194.25 99.626 1193.95 99.8323 1193.59 99.9721C1193.23 100.108 1192.83 100.169 1192.39 100.153C1191.94 100.137 1191.55 100.049 1191.2 99.8888C1190.86 99.7245 1190.57 99.4973 1190.34 99.2074C1190.1 98.9174 1189.93 98.5705 1189.81 98.1667C1189.7 97.759 1189.65 97.3041 1189.67 96.8021C1189.68 96.3077 1189.76 95.863 1189.91 95.4682C1190.05 95.0734 1190.25 94.7395 1190.5 94.4665C1190.75 94.1936 1191.06 93.989 1191.41 93.8529C1191.77 93.713 1192.17 93.6508 1192.61 93.6664C1193.06 93.6819 1193.45 93.7719 1193.8 93.9362C1194.15 94.0969 1194.44 94.3222 1194.67 94.6122C1194.9 94.9021 1195.08 95.249 1195.19 95.6529C1195.31 96.0567 1195.36 96.5059 1195.34 97.0003Z" fill="white"/>
<path d="M1183.73 93.5469L1186.33 93.6377C1187.08 93.6638 1187.63 93.8221 1187.99 94.1126C1188.35 94.4032 1188.52 94.8129 1188.51 95.3416C1188.5 95.623 1188.42 95.8583 1188.28 96.0475C1188.13 96.2367 1187.95 96.4016 1187.72 96.542C1188.03 96.675 1188.29 96.859 1188.47 97.0938C1188.65 97.3286 1188.73 97.6267 1188.72 97.988C1188.71 98.2733 1188.66 98.5284 1188.55 98.7532C1188.45 98.9781 1188.3 99.167 1188.1 99.32C1187.9 99.473 1187.65 99.5879 1187.34 99.6649C1187.04 99.7382 1186.69 99.7678 1186.28 99.7536L1183.52 99.657L1183.73 93.5469ZM1184.6 98.855L1186.19 98.9108C1186.47 98.9205 1186.7 98.9076 1186.89 98.8721C1187.07 98.833 1187.22 98.7735 1187.34 98.6937C1187.45 98.6139 1187.53 98.5158 1187.58 98.3995C1187.63 98.2832 1187.66 98.1509 1187.66 98.0025C1187.67 97.8542 1187.65 97.7203 1187.61 97.6008C1187.57 97.4775 1187.49 97.374 1187.39 97.2903C1187.28 97.2027 1187.13 97.1348 1186.95 97.0864C1186.77 97.0344 1186.54 97.0036 1186.26 96.9939L1184.66 96.9381L1184.6 98.855ZM1184.69 96.1679L1186.28 96.2233C1186.63 96.2357 1186.91 96.1751 1187.12 96.0415C1187.33 95.908 1187.44 95.6929 1187.45 95.3962C1187.46 95.2288 1187.44 95.089 1187.38 94.9767C1187.33 94.8606 1187.26 94.7667 1187.16 94.6949C1187.07 94.6231 1186.96 94.5718 1186.84 94.5409C1186.73 94.5064 1186.61 94.4869 1186.48 94.4826L1184.75 94.4222L1184.69 96.1679Z" fill="white"/>
<path d="M1177.15 95.146C1177.18 94.7737 1177.26 94.4624 1177.39 94.2121C1177.53 93.958 1177.72 93.7549 1177.94 93.6029C1178.17 93.4508 1178.43 93.3458 1178.74 93.2879C1179.04 93.2262 1179.37 93.2016 1179.73 93.2141C1180.03 93.2245 1180.31 93.2649 1180.59 93.3355C1180.87 93.4062 1181.11 93.5138 1181.33 93.6582C1181.54 93.7989 1181.71 93.9799 1181.83 94.2012C1181.95 94.4189 1182.01 94.6817 1182 94.9898L1181.88 98.544C1181.87 98.6429 1181.9 98.7294 1181.95 98.8035C1182 98.8738 1182.08 98.9111 1182.2 98.9152C1182.25 98.917 1182.31 98.9152 1182.37 98.9096C1182.42 98.9001 1182.48 98.8908 1182.54 98.8815L1182.52 99.606C1182.43 99.6258 1182.34 99.6437 1182.25 99.6596C1182.17 99.6757 1182.07 99.6817 1181.95 99.6776C1181.77 99.6712 1181.61 99.6505 1181.48 99.6154C1181.35 99.5805 1181.24 99.5272 1181.15 99.4555C1181.07 99.3802 1181 99.2865 1180.96 99.1745C1180.91 99.0587 1180.88 98.9187 1180.87 98.7547C1180.74 98.8909 1180.6 99.0173 1180.45 99.134C1180.3 99.2468 1180.14 99.3458 1179.95 99.4308C1179.77 99.512 1179.57 99.5735 1179.35 99.6153C1179.13 99.6608 1178.88 99.6787 1178.6 99.669C1178.36 99.6608 1178.13 99.6147 1177.91 99.5308C1177.69 99.4471 1177.5 99.3279 1177.32 99.1733C1177.15 99.0189 1177.02 98.8314 1176.92 98.6109C1176.82 98.3866 1176.78 98.1299 1176.79 97.8408C1176.8 97.5252 1176.86 97.2551 1176.98 97.0306C1177.09 96.8023 1177.24 96.6151 1177.41 96.469C1177.59 96.319 1177.79 96.206 1178.01 96.1301C1178.24 96.0541 1178.46 96.0068 1178.69 95.9881L1180.42 95.837C1180.58 95.8237 1180.71 95.7654 1180.81 95.6621C1180.9 95.5551 1180.96 95.3818 1180.97 95.1422C1180.98 94.7733 1180.87 94.5047 1180.63 94.3365C1180.4 94.1645 1180.05 94.0707 1179.6 94.0549C1179.14 94.0387 1178.79 94.1255 1178.55 94.3153C1178.32 94.5013 1178.18 94.7896 1178.13 95.1803L1177.15 95.146ZM1180.9 96.4479C1180.81 96.5058 1180.71 96.5535 1180.58 96.5909C1180.46 96.6247 1180.32 96.6523 1180.17 96.6738C1180.02 96.6952 1179.86 96.7144 1179.69 96.7314C1179.53 96.7446 1179.36 96.7596 1179.19 96.7766C1179 96.7966 1178.82 96.8285 1178.66 96.8724C1178.5 96.9163 1178.36 96.9761 1178.24 97.0518C1178.12 97.1276 1178.02 97.2214 1177.95 97.3332C1177.89 97.4413 1177.85 97.5713 1177.84 97.7235C1177.84 97.8984 1177.86 98.0534 1177.91 98.1884C1177.96 98.3235 1178.03 98.4383 1178.12 98.5329C1178.22 98.6277 1178.33 98.7002 1178.47 98.7507C1178.61 98.8011 1178.75 98.8292 1178.92 98.8349C1179.02 98.8384 1179.14 98.8312 1179.27 98.813C1179.41 98.791 1179.55 98.7578 1179.69 98.7132C1179.83 98.6687 1179.97 98.6107 1180.11 98.5393C1180.24 98.4642 1180.37 98.3734 1180.48 98.2668C1180.59 98.1602 1180.68 98.0377 1180.75 97.8992C1180.82 97.7608 1180.86 97.6041 1180.86 97.4291L1180.9 96.4479Z" fill="white"/>
<path d="M1172.87 95.7463L1173.41 95.7648C1173.55 95.7698 1173.69 95.7578 1173.85 95.7288C1174 95.6999 1174.14 95.6515 1174.27 95.5836C1174.4 95.512 1174.5 95.4186 1174.59 95.3034C1174.67 95.1885 1174.72 95.0473 1174.73 94.88C1174.73 94.7582 1174.71 94.6413 1174.66 94.5292C1174.61 94.4133 1174.54 94.3118 1174.44 94.2245C1174.35 94.1336 1174.22 94.0608 1174.07 94.006C1173.92 93.9512 1173.75 93.9203 1173.54 93.9133C1173.44 93.9096 1173.31 93.9204 1173.17 93.9458C1173.02 93.9712 1172.88 94.0232 1172.73 94.102C1172.59 94.1771 1172.47 94.2888 1172.35 94.4371C1172.24 94.5817 1172.16 94.7733 1172.12 95.0118L1171.14 94.9775C1171.18 94.7046 1171.24 94.4669 1171.33 94.2645C1171.42 94.0582 1171.53 93.8812 1171.67 93.7335C1171.8 93.5857 1171.94 93.4632 1172.1 93.366C1172.26 93.2689 1172.43 93.1928 1172.6 93.1378C1172.77 93.0829 1172.95 93.0451 1173.12 93.0245C1173.29 93.0039 1173.45 92.9963 1173.61 93.0017C1173.88 93.0113 1174.15 93.0568 1174.42 93.1384C1174.68 93.2161 1174.91 93.3309 1175.12 93.4828C1175.33 93.6309 1175.49 93.8157 1175.61 94.037C1175.74 94.2583 1175.79 94.5135 1175.78 94.8025C1175.77 94.9889 1175.74 95.1534 1175.68 95.2961C1175.63 95.4349 1175.55 95.5561 1175.46 95.6595C1175.37 95.7631 1175.27 95.851 1175.17 95.9234C1175.06 95.9919 1174.95 96.0491 1174.84 96.095V96.1235C1174.95 96.1463 1175.07 96.1903 1175.19 96.2557C1175.32 96.3172 1175.44 96.4051 1175.54 96.5192C1175.65 96.6296 1175.74 96.7716 1175.8 96.9453C1175.87 97.1153 1175.9 97.322 1175.9 97.5654C1175.88 97.9077 1175.8 98.2018 1175.64 98.4476C1175.49 98.6936 1175.29 98.8961 1175.05 99.0552C1174.81 99.2105 1174.54 99.323 1174.24 99.3925C1173.94 99.4658 1173.64 99.4972 1173.34 99.4867C1172.95 99.4732 1172.6 99.4114 1172.29 99.3015C1171.98 99.1917 1171.71 99.0416 1171.49 98.8511C1171.27 98.6605 1171.1 98.4355 1170.97 98.1758C1170.84 97.9164 1170.77 97.6321 1170.76 97.3231L1171.81 97.36C1171.83 97.5853 1171.89 97.7739 1171.99 97.9259C1172.09 98.0778 1172.2 98.2 1172.35 98.2925C1172.49 98.385 1172.65 98.4534 1172.82 98.4975C1173 98.5418 1173.18 98.5671 1173.36 98.5735C1173.84 98.5904 1174.21 98.506 1174.45 98.3204C1174.7 98.1349 1174.83 97.8786 1174.85 97.5516C1174.85 97.4108 1174.83 97.2845 1174.79 97.1726C1174.75 97.0609 1174.68 96.9652 1174.58 96.8855C1174.48 96.8021 1174.35 96.7383 1174.18 96.6943C1174.01 96.6466 1173.8 96.6184 1173.55 96.6097C1173.5 96.6079 1173.45 96.6078 1173.38 96.6094C1173.32 96.6073 1173.26 96.607 1173.19 96.6085C1173.13 96.6102 1173.07 96.6138 1173.01 96.6193C1172.95 96.6209 1172.89 96.6228 1172.84 96.6249L1172.87 95.7463Z" fill="white"/>
<path d="M1169.04 96.0809C1169.05 95.7424 1169.03 95.4311 1168.96 95.147C1168.89 94.8591 1168.79 94.6098 1168.64 94.3991C1168.5 94.1884 1168.32 94.0221 1168.1 93.9002C1167.88 93.7746 1167.62 93.7067 1167.33 93.6964C1167.04 93.6862 1166.78 93.7362 1166.56 93.8464C1166.33 93.9528 1166.14 94.106 1165.98 94.3061C1165.82 94.5062 1165.7 94.7475 1165.61 95.0301C1165.53 95.3089 1165.48 95.6175 1165.47 95.956C1165.45 96.2983 1165.48 96.6153 1165.55 96.907C1165.61 97.1949 1165.72 97.4442 1165.86 97.6549C1166.01 97.8656 1166.19 98.0338 1166.4 98.1594C1166.62 98.2812 1166.88 98.3472 1167.17 98.3574C1167.46 98.3677 1167.72 98.3196 1167.95 98.2132C1168.17 98.1031 1168.37 97.948 1168.53 97.748C1168.69 97.5479 1168.81 97.3066 1168.89 97.024C1168.98 96.7376 1169.03 96.4232 1169.04 96.0809ZM1170.09 96.1176C1170.07 96.6196 1169.99 97.07 1169.85 97.4686C1169.71 97.8634 1169.51 98.1973 1169.26 98.4703C1169 98.7432 1168.7 98.9496 1168.34 99.0894C1167.98 99.2255 1167.58 99.2858 1167.14 99.2702C1166.69 99.2547 1166.3 99.1666 1165.95 99.0061C1165.61 98.8417 1165.32 98.6146 1165.09 98.3246C1164.85 98.0347 1164.68 97.6878 1164.56 97.2839C1164.45 96.8763 1164.4 96.4214 1164.42 95.9194C1164.43 95.4249 1164.51 94.9803 1164.66 94.5855C1164.8 94.1906 1165 93.8567 1165.25 93.5838C1165.5 93.3108 1165.81 93.1063 1166.16 92.9702C1166.52 92.8303 1166.92 92.7681 1167.36 92.7836C1167.81 92.7992 1168.2 92.8891 1168.55 93.0535C1168.9 93.2142 1169.19 93.4395 1169.42 93.7294C1169.65 94.0194 1169.83 94.3663 1169.94 94.7701C1170.06 95.174 1170.11 95.6232 1170.09 96.1176Z" fill="white"/>
<path d="M1158.48 92.6641L1161.08 92.7549C1161.83 92.7809 1162.38 92.9392 1162.74 93.2297C1163.1 93.5204 1163.27 93.9301 1163.25 94.4587C1163.25 94.7402 1163.17 94.9755 1163.02 95.1647C1162.88 95.3539 1162.69 95.5187 1162.46 95.6592C1162.78 95.7922 1163.03 95.9761 1163.22 96.211C1163.4 96.4458 1163.48 96.7439 1163.47 97.1052C1163.46 97.3905 1163.4 97.6455 1163.3 97.8704C1163.2 98.0953 1163.05 98.2842 1162.85 98.4372C1162.65 98.5901 1162.4 98.7051 1162.09 98.7821C1161.79 98.8554 1161.44 98.885 1161.03 98.8707L1158.27 98.7741L1158.48 92.6641ZM1159.35 97.9721L1160.94 98.0279C1161.22 98.0376 1161.45 98.0247 1161.64 97.9893C1161.82 97.9501 1161.97 97.8907 1162.09 97.8108C1162.2 97.731 1162.28 97.633 1162.33 97.5166C1162.38 97.4003 1162.41 97.268 1162.41 97.1197C1162.42 96.9714 1162.4 96.8374 1162.36 96.7179C1162.32 96.5946 1162.24 96.4911 1162.14 96.4074C1162.03 96.3199 1161.88 96.252 1161.7 96.2036C1161.52 96.1516 1161.29 96.1207 1161.01 96.111L1159.41 96.0553L1159.35 97.9721ZM1159.44 95.2851L1161.02 95.3405C1161.38 95.3528 1161.66 95.2922 1161.87 95.1587C1162.08 95.0251 1162.19 94.81 1162.2 94.5134C1162.21 94.346 1162.18 94.2062 1162.13 94.0939C1162.08 93.9778 1162 93.8839 1161.91 93.8121C1161.82 93.7403 1161.71 93.689 1161.59 93.6581C1161.48 93.6236 1161.35 93.6041 1161.23 93.5997L1159.5 93.5394L1159.44 95.2851Z" fill="white"/>
<path d="M1156.14 95.6356C1156.15 95.2971 1156.12 94.9858 1156.06 94.7017C1155.99 94.4138 1155.88 94.1645 1155.74 93.9538C1155.59 93.7431 1155.41 93.5768 1155.19 93.4549C1154.97 93.3293 1154.72 93.2614 1154.43 93.2511C1154.13 93.2409 1153.87 93.2909 1153.65 93.4011C1153.43 93.5075 1153.23 93.6607 1153.07 93.8608C1152.92 94.0609 1152.79 94.3022 1152.71 94.5848C1152.62 94.8636 1152.57 95.1722 1152.56 95.5107C1152.55 95.853 1152.57 96.17 1152.64 96.4617C1152.71 96.7496 1152.81 96.9989 1152.96 97.2096C1153.1 97.4203 1153.28 97.5885 1153.5 97.7141C1153.72 97.8359 1153.97 97.9019 1154.26 97.9121C1154.56 97.9224 1154.82 97.8743 1155.04 97.7679C1155.27 97.6578 1155.46 97.5027 1155.62 97.3027C1155.78 97.1026 1155.9 96.8613 1155.99 96.5787C1156.08 96.2923 1156.12 95.9779 1156.14 95.6356ZM1157.19 95.6723C1157.17 96.1743 1157.09 96.6247 1156.95 97.0233C1156.8 97.4181 1156.6 97.752 1156.35 98.025C1156.1 98.2979 1155.79 98.5043 1155.43 98.6441C1155.08 98.7802 1154.68 98.8405 1154.23 98.8249C1153.79 98.8094 1153.39 98.7213 1153.05 98.5608C1152.7 98.3964 1152.41 98.1693 1152.18 97.8794C1151.95 97.5894 1151.77 97.2425 1151.66 96.8386C1151.54 96.431 1151.49 95.9761 1151.51 95.4741C1151.53 94.9796 1151.61 94.535 1151.75 94.1402C1151.89 93.7453 1152.09 93.4114 1152.35 93.1385C1152.6 92.8655 1152.9 92.661 1153.26 92.5249C1153.61 92.385 1154.01 92.3228 1154.46 92.3383C1154.9 92.3539 1155.3 92.4438 1155.64 92.6082C1155.99 92.7689 1156.28 92.9942 1156.52 93.2841C1156.75 93.5741 1156.92 93.921 1157.04 94.3248C1157.15 94.7287 1157.2 95.1779 1157.19 95.6723Z" fill="white"/>
<path d="M1143.71 89.8672L1144.83 89.9063L1144.71 93.3635L1149.17 93.5193L1149.29 90.0621L1150.41 90.1013L1150.12 98.4877L1149 98.4484L1149.13 94.5006L1144.67 94.3448L1144.53 98.2926L1143.42 98.2536L1143.71 89.8672Z" fill="white"/>
<path d="M1137.09 96.7891L1138.28 96.8307L1138.24 98.0744L1137.04 98.0328L1137.09 96.7891Z" fill="white"/>
<path d="M1134.4 92.7402L1132.06 92.6586L1131.97 94.1231C1131.92 94.864 1131.84 95.482 1131.73 95.977C1131.62 96.4682 1131.48 96.8613 1131.31 97.1562C1131.15 97.4512 1130.95 97.6576 1130.72 97.7752C1130.49 97.8929 1130.23 97.9467 1129.94 97.9366C1129.84 97.9329 1129.74 97.9125 1129.66 97.8755C1129.59 97.8424 1129.53 97.808 1129.49 97.7723L1129.52 96.8481C1129.67 96.9104 1129.8 96.9435 1129.91 96.9475C1129.99 96.9502 1130.07 96.9396 1130.14 96.9155C1130.22 96.8915 1130.29 96.8426 1130.36 96.7688C1130.43 96.6951 1130.5 96.5908 1130.56 96.4559C1130.62 96.3172 1130.68 96.1364 1130.73 95.9134C1130.78 95.6906 1130.83 95.4199 1130.86 95.1014C1130.91 94.783 1130.94 94.4034 1130.97 93.9626L1131.1 91.7109L1135.48 91.8641L1135.27 97.9742L1134.22 97.9375L1134.4 92.7402Z" fill="white"/>
<path d="M1123.84 91.4531L1124.99 91.4933L1126.44 96.5249L1126.47 96.5257L1128.27 91.6077L1129.42 91.6479L1126.86 97.9218C1126.73 98.2372 1126.62 98.5111 1126.51 98.7434C1126.4 98.9758 1126.3 99.1721 1126.2 99.3323C1126.1 99.4963 1125.99 99.6279 1125.89 99.7272C1125.79 99.8265 1125.68 99.9027 1125.56 99.9556C1125.45 100.013 1125.32 100.048 1125.17 100.062C1125.03 100.08 1124.87 100.086 1124.68 100.079C1124.53 100.074 1124.41 100.062 1124.32 100.044C1124.24 100.029 1124.16 100.012 1124.1 99.9902L1124.13 99.0432C1124.2 99.0684 1124.29 99.0943 1124.4 99.121C1124.51 99.1477 1124.62 99.1631 1124.75 99.1674C1124.94 99.1741 1125.1 99.1321 1125.22 99.0411C1125.34 98.9541 1125.44 98.8261 1125.51 98.6572L1125.88 97.8077L1123.84 91.4531Z" fill="white"/>
<path d="M1452.38 194.977V190.608H1452.36L1449.81 194.977H1448.44V188.523H1449.74V192.918H1449.76L1452.31 188.523H1453.68V194.977H1452.38Z" fill="#333333"/>
<path d="M1443.06 188.523H1447.56V194.977H1446.21V189.633H1444.32L1444.33 190.608C1444.33 191.197 1444.32 191.716 1444.29 192.167C1444.26 192.615 1444.22 193.006 1444.16 193.34C1444.1 193.67 1444.02 193.948 1443.93 194.174C1443.84 194.399 1443.73 194.581 1443.6 194.718C1443.48 194.853 1443.33 194.95 1443.17 195.008C1443.01 195.067 1442.83 195.096 1442.64 195.096C1442.48 195.096 1442.34 195.086 1442.22 195.065C1442.1 195.048 1441.98 195.014 1441.86 194.964L1441.85 193.73C1441.9 193.751 1441.94 193.768 1441.98 193.783C1442.03 193.795 1442.07 193.805 1442.12 193.814C1442.16 193.82 1442.2 193.824 1442.24 193.827C1442.27 193.83 1442.3 193.831 1442.32 193.831C1442.4 193.831 1442.48 193.821 1442.54 193.801C1442.61 193.777 1442.68 193.729 1442.73 193.656C1442.78 193.583 1442.83 193.477 1442.87 193.34C1442.91 193.202 1442.95 193.019 1442.97 192.791C1443 192.562 1443.02 192.28 1443.04 191.943C1443.05 191.607 1443.06 191.204 1443.06 190.736V188.523Z" fill="#333333"/>
<path d="M1439.94 194.977V190.608H1439.92L1437.37 194.977H1436V188.523H1437.3V192.918H1437.32L1439.87 188.523H1441.24V194.977H1439.94Z" fill="#333333"/>
<path d="M1431.25 189.221V188.523H1432.54V189.221C1432.92 189.232 1433.25 189.281 1433.54 189.366C1433.82 189.448 1434.07 189.556 1434.28 189.691C1434.49 189.822 1434.67 189.973 1434.81 190.143C1434.95 190.31 1435.06 190.485 1435.14 190.67C1435.23 190.854 1435.29 191.04 1435.32 191.227C1435.36 191.412 1435.38 191.586 1435.38 191.75C1435.38 192.101 1435.31 192.428 1435.17 192.729C1435.04 193.028 1434.85 193.288 1434.61 193.511C1434.36 193.733 1434.06 193.912 1433.71 194.047C1433.36 194.178 1432.97 194.254 1432.54 194.275V194.977H1431.25V194.275C1430.82 194.254 1430.42 194.178 1430.07 194.047C1429.72 193.912 1429.43 193.733 1429.18 193.511C1428.93 193.288 1428.74 193.028 1428.61 192.729C1428.48 192.428 1428.41 192.101 1428.41 191.75C1428.41 191.586 1428.43 191.412 1428.46 191.227C1428.5 191.04 1428.56 190.854 1428.64 190.67C1428.73 190.485 1428.84 190.31 1428.98 190.143C1429.12 189.973 1429.3 189.822 1429.51 189.691C1429.72 189.556 1429.97 189.448 1430.25 189.366C1430.54 189.281 1430.87 189.232 1431.25 189.221ZM1430.71 193.247C1430.89 193.309 1431.07 193.34 1431.25 193.34V190.156C1430.94 190.165 1430.69 190.219 1430.48 190.318C1430.29 190.418 1430.13 190.542 1430.01 190.692C1429.9 190.841 1429.82 191.005 1429.77 191.184C1429.73 191.362 1429.7 191.536 1429.71 191.706C1429.71 192.002 1429.75 192.254 1429.85 192.461C1429.94 192.666 1430.07 192.835 1430.21 192.966C1430.36 193.095 1430.53 193.189 1430.71 193.247ZM1432.54 190.156V193.331C1432.72 193.331 1432.89 193.302 1433.08 193.243C1433.26 193.182 1433.43 193.086 1433.57 192.958C1433.72 192.826 1433.84 192.656 1433.94 192.448C1434.03 192.24 1434.08 191.989 1434.08 191.693C1434.08 191.526 1434.06 191.355 1434.01 191.179C1433.97 191.001 1433.89 190.838 1433.77 190.692C1433.65 190.542 1433.49 190.418 1433.3 190.318C1433.1 190.219 1432.85 190.165 1432.54 190.156Z" fill="#333333"/>
<path d="M1461 184.977V182.093H1458.47V184.977H1457.12V178.523H1458.47V180.977H1461V178.523H1462.35V184.977H1461Z" fill="#333333"/>
<path d="M1451.9 184.88C1451.51 184.707 1451.18 184.47 1450.93 184.168C1450.67 183.864 1450.48 183.505 1450.35 183.093C1450.22 182.677 1450.15 182.229 1450.15 181.749C1450.15 181.266 1450.22 180.818 1450.35 180.405C1450.48 179.992 1450.67 179.635 1450.93 179.334C1451.18 179.029 1451.51 178.791 1451.9 178.618C1452.29 178.445 1452.74 178.359 1453.26 178.359C1453.74 178.359 1454.17 178.445 1454.55 178.618C1454.93 178.791 1455.26 179.029 1455.52 179.334C1455.79 179.635 1456 179.992 1456.14 180.405C1456.29 180.818 1456.36 181.266 1456.36 181.749C1456.36 182.229 1456.29 182.677 1456.14 183.093C1456 183.505 1455.79 183.864 1455.52 184.168C1455.26 184.47 1454.93 184.707 1454.55 184.88C1454.17 185.052 1453.74 185.139 1453.26 185.139C1452.74 185.139 1452.29 185.052 1451.9 184.88ZM1451.5 181.749C1451.5 182.071 1451.54 182.367 1451.62 182.636C1451.7 182.908 1451.82 183.144 1451.97 183.343C1452.12 183.539 1452.3 183.693 1452.52 183.804C1452.74 183.915 1452.98 183.971 1453.26 183.971C1453.53 183.971 1453.78 183.915 1454 183.804C1454.21 183.693 1454.4 183.539 1454.54 183.343C1454.7 183.144 1454.81 182.91 1454.89 182.64C1454.97 182.368 1455.01 182.071 1455.01 181.749C1455.01 181.427 1454.97 181.131 1454.89 180.862C1454.81 180.59 1454.7 180.355 1454.54 180.159C1454.4 179.96 1454.21 179.805 1454 179.694C1453.78 179.583 1453.53 179.527 1453.26 179.527C1452.98 179.527 1452.74 179.583 1452.52 179.694C1452.3 179.805 1452.12 179.96 1451.97 180.159C1451.82 180.355 1451.7 180.59 1451.62 180.862C1451.54 181.131 1451.5 181.427 1451.5 181.749Z" fill="#333333"/>
<path d="M1448.1 184.977V180.608H1448.08L1445.53 184.977H1444.16V178.523H1445.45V182.918H1445.47L1448.02 178.523H1449.39V184.977H1448.1Z" fill="#333333"/>
<path d="M1442.52 184.977H1438.45V186.361H1437.28V183.862H1437.84C1437.91 183.681 1437.98 183.495 1438.04 183.304C1438.11 183.114 1438.17 182.908 1438.23 182.685C1438.29 182.463 1438.34 182.218 1438.39 181.952C1438.44 181.686 1438.48 181.386 1438.52 181.052C1438.56 180.715 1438.59 180.34 1438.61 179.928C1438.64 179.512 1438.65 179.044 1438.66 178.523H1443.06V183.862H1443.68V186.361H1442.52V184.977ZM1439.46 183.041C1439.38 183.322 1439.29 183.596 1439.19 183.862H1441.71V179.633H1439.85C1439.84 179.751 1439.84 179.9 1439.83 180.081C1439.83 180.263 1439.82 180.466 1439.81 180.692C1439.79 180.914 1439.77 181.156 1439.74 181.416C1439.71 181.674 1439.68 181.94 1439.63 182.215C1439.58 182.488 1439.53 182.763 1439.46 183.041Z" fill="#333333"/>
<path d="M1437.25 184.977H1435.79L1435.37 183.647H1432.99L1432.54 184.977H1431.12L1433.43 178.523H1434.97L1437.25 184.977ZM1435 182.532L1434.19 179.976H1434.18L1433.35 182.532H1435Z" fill="#333333"/>
<path d="M1425.81 178.523H1431.1V179.633H1429.13V184.977H1427.78V179.633H1425.81V178.523Z" fill="#333333"/>
<path d="M1422.14 183.817C1422.34 183.92 1422.56 183.971 1422.8 183.971C1423.09 183.971 1423.32 183.927 1423.5 183.839C1423.67 183.751 1423.82 183.644 1423.92 183.518C1424.03 183.393 1424.11 183.261 1424.16 183.123C1424.22 182.986 1424.26 182.866 1424.29 182.763H1425.62C1425.55 183.167 1425.43 183.518 1425.26 183.817C1425.09 184.113 1424.88 184.359 1424.64 184.555C1424.4 184.751 1424.12 184.897 1423.82 184.994C1423.52 185.091 1423.2 185.139 1422.85 185.139C1422.37 185.139 1421.95 185.06 1421.58 184.902C1421.21 184.741 1420.9 184.512 1420.64 184.217C1420.39 183.921 1420.2 183.565 1420.07 183.15C1419.93 182.731 1419.87 182.264 1419.87 181.749C1419.87 181.351 1419.91 180.991 1419.98 180.669C1420.06 180.347 1420.16 180.061 1420.3 179.812C1420.44 179.561 1420.6 179.344 1420.78 179.162C1420.97 178.978 1421.17 178.827 1421.38 178.71C1421.6 178.59 1421.83 178.502 1422.07 178.447C1422.31 178.388 1422.56 178.359 1422.8 178.359C1423.15 178.359 1423.46 178.396 1423.74 178.469C1424.01 178.542 1424.25 178.64 1424.45 178.763C1424.66 178.886 1424.83 179.026 1424.98 179.184C1425.12 179.343 1425.24 179.506 1425.33 179.676C1425.42 179.843 1425.49 180.011 1425.54 180.181C1425.58 180.348 1425.61 180.502 1425.62 180.642H1424.28C1424.26 180.581 1424.24 180.511 1424.21 180.432C1424.18 180.35 1424.15 180.268 1424.1 180.186C1424.06 180.104 1424 180.023 1423.93 179.944C1423.86 179.865 1423.78 179.795 1423.68 179.733C1423.57 179.672 1423.45 179.622 1423.31 179.584C1423.16 179.546 1422.99 179.527 1422.8 179.527C1422.72 179.527 1422.62 179.537 1422.51 179.558C1422.4 179.578 1422.29 179.618 1422.17 179.676C1422.05 179.732 1421.94 179.811 1421.82 179.913C1421.71 180.016 1421.61 180.15 1421.51 180.317C1421.43 180.481 1421.36 180.68 1421.3 180.915C1421.24 181.149 1421.22 181.427 1421.22 181.749C1421.22 182.097 1421.25 182.409 1421.33 182.684C1421.4 182.959 1421.5 183.192 1421.64 183.382C1421.78 183.573 1421.95 183.718 1422.14 183.817Z" fill="#333333"/>
<path d="M611.34 451.996C611.081 451.689 610.912 451.387 610.832 451.089C610.75 450.789 610.74 450.495 610.802 450.208C610.863 449.921 610.99 449.642 611.182 449.371C611.374 449.094 611.613 448.827 611.9 448.57C612.138 448.356 612.39 448.174 612.657 448.023C612.926 447.869 613.197 447.769 613.47 447.723C613.739 447.674 614.004 447.69 614.264 447.77C614.524 447.845 614.765 448.006 614.986 448.253L617.544 451.104C617.615 451.183 617.698 451.233 617.793 451.252C617.885 451.269 617.978 451.235 618.073 451.15C618.116 451.112 618.157 451.069 618.197 451.022C618.235 450.972 618.274 450.92 618.315 450.867L618.836 451.448C618.782 451.529 618.727 451.609 618.671 451.687C618.617 451.763 618.543 451.843 618.449 451.928C618.302 452.059 618.165 452.161 618.036 452.232C617.911 452.301 617.787 452.34 617.664 452.351C617.542 452.356 617.421 452.332 617.302 452.279C617.18 452.223 617.055 452.135 616.925 452.015C616.922 452.221 616.907 452.425 616.879 452.626C616.848 452.825 616.793 453.025 616.716 453.227C616.635 453.426 616.524 453.625 616.383 453.823C616.244 454.024 616.064 454.225 615.841 454.425C615.652 454.595 615.44 454.73 615.205 454.83C614.974 454.928 614.733 454.982 614.483 454.991C614.236 454.998 613.991 454.953 613.75 454.856C613.506 454.756 613.28 454.59 613.072 454.358C612.844 454.105 612.691 453.848 612.613 453.589C612.531 453.326 612.504 453.072 612.532 452.827C612.557 452.578 612.628 452.341 612.744 452.116C612.861 451.89 613.001 451.684 613.165 451.498L614.391 450.093C614.508 449.96 614.565 449.818 614.562 449.667C614.558 449.51 614.471 449.336 614.298 449.143C614.033 448.848 613.745 448.723 613.435 448.77C613.125 448.812 612.788 448.995 612.425 449.321C612.053 449.655 611.847 449.983 611.806 450.306C611.763 450.626 611.87 450.954 612.127 451.29L611.34 451.996ZM615.22 450.208C615.197 450.317 615.15 450.433 615.079 450.557C615.009 450.675 614.924 450.798 614.824 450.926C614.725 451.054 614.616 451.188 614.498 451.327C614.377 451.462 614.258 451.6 614.14 451.738C614.007 451.896 613.894 452.053 613.802 452.208C613.709 452.362 613.644 452.514 613.607 452.663C613.57 452.812 613.567 452.955 613.597 453.093C613.625 453.228 613.693 453.357 613.803 453.479C613.928 453.619 614.061 453.723 614.199 453.792C614.341 453.858 614.482 453.893 614.624 453.898C614.769 453.9 614.913 453.87 615.056 453.808C615.199 453.746 615.336 453.656 615.467 453.538C615.549 453.464 615.635 453.37 615.726 453.256C615.813 453.139 615.896 453.01 615.973 452.869C616.05 452.728 616.115 452.579 616.167 452.423C616.219 452.26 616.248 452.096 616.255 451.931C616.261 451.766 616.239 451.604 616.189 451.444C616.14 451.285 616.052 451.135 615.926 450.995L615.22 450.208Z" fill="white"/>
<path d="M604.898 455.13L606.985 453.258C607.583 452.722 608.129 452.432 608.625 452.389C609.124 452.344 609.564 452.533 609.944 452.957C610.147 453.183 610.263 453.422 610.293 453.677C610.322 453.931 610.301 454.198 610.227 454.478C610.574 454.343 610.906 454.299 611.223 454.345C611.54 454.391 611.828 454.559 612.088 454.849C612.293 455.078 612.44 455.318 612.528 455.569C612.616 455.821 612.64 456.08 612.599 456.348C612.558 456.616 612.449 456.893 612.271 457.179C612.093 457.46 611.841 457.747 611.515 458.039L609.296 460.031L604.898 455.13ZM609.534 458.603L610.815 457.453C611.038 457.253 611.207 457.071 611.324 456.906C611.44 456.735 611.513 456.577 611.541 456.43C611.569 456.284 611.559 456.147 611.511 456.019C611.463 455.892 611.385 455.769 611.279 455.65C611.172 455.531 611.058 455.44 610.936 455.379C610.812 455.314 610.677 455.289 610.531 455.305C610.382 455.317 610.218 455.373 610.039 455.474C609.859 455.569 609.658 455.716 609.436 455.916L608.155 457.065L609.534 458.603ZM607.6 456.448L608.872 455.306C609.156 455.052 609.329 454.794 609.393 454.533C609.456 454.273 609.381 454.023 609.168 453.785C609.047 453.651 608.925 453.56 608.799 453.513C608.672 453.463 608.545 453.444 608.419 453.458C608.294 453.471 608.173 453.511 608.056 453.577C607.939 453.638 607.831 453.713 607.73 453.803L606.344 455.048L607.6 456.448Z" fill="white"/>
<path d="M599.765 459.732L600.607 458.977L602.733 461.347L603.082 456.756L604.185 455.766L603.825 459.996L608.619 460.634L607.534 461.607L603.626 461.099L603.472 462.171L605.004 463.877L604.162 464.633L599.765 459.732Z" fill="white"/>
<path d="M601.781 463.658C601.876 463.788 601.968 463.939 602.057 464.113C602.149 464.283 602.225 464.468 602.284 464.669C602.34 464.866 602.372 465.077 602.38 465.301C602.391 465.522 602.366 465.752 602.304 465.989C602.242 466.221 602.135 466.457 601.982 466.699C601.833 466.943 601.627 467.183 601.364 467.418C601.221 467.547 601.054 467.664 600.862 467.77C600.673 467.879 600.466 467.96 600.239 468.015C600.016 468.067 599.778 468.09 599.526 468.085C599.274 468.074 599.01 468.02 598.734 467.92C598.461 467.819 598.18 467.669 597.892 467.47C597.601 467.269 597.308 467.003 597.012 466.674C596.648 466.268 596.379 465.851 596.205 465.424C596.028 464.994 595.934 464.579 595.924 464.181C595.916 463.78 595.986 463.404 596.133 463.052C596.282 462.697 596.499 462.393 596.783 462.138C597.039 461.908 597.289 461.733 597.534 461.613C597.781 461.49 598.02 461.408 598.248 461.369C598.477 461.329 598.696 461.325 598.906 461.356C599.113 461.385 599.308 461.439 599.489 461.518C599.671 461.592 599.839 461.684 599.993 461.794C600.149 461.901 600.288 462.013 600.41 462.13L599.623 462.836C599.282 462.542 598.932 462.385 598.573 462.366C598.217 462.343 597.87 462.484 597.531 462.788C597.299 462.996 597.139 463.225 597.05 463.476C596.964 463.724 596.94 463.985 596.977 464.26C597.015 464.529 597.113 464.81 597.271 465.103C597.43 465.39 597.638 465.677 597.895 465.964C598.185 466.287 598.466 466.539 598.738 466.719C599.007 466.896 599.266 467.01 599.516 467.062C599.763 467.11 600 467.098 600.228 467.026C600.455 466.948 600.673 466.817 600.88 466.63C601.027 466.499 601.142 466.349 601.227 466.179C601.309 466.006 601.356 465.823 601.37 465.63C601.38 465.433 601.355 465.227 601.294 465.012C601.233 464.796 601.133 464.581 600.994 464.364L601.781 463.658Z" fill="white"/>
<path d="M595.478 467.987C595.235 467.716 594.981 467.495 594.717 467.324C594.451 467.15 594.183 467.035 593.913 466.98C593.643 466.925 593.377 466.932 593.115 467.002C592.854 467.066 592.605 467.204 592.37 467.415C592.136 467.625 591.972 467.857 591.88 468.111C591.785 468.361 591.751 468.623 591.776 468.897C591.802 469.172 591.887 469.45 592.032 469.734C592.173 470.014 592.366 470.29 592.609 470.562C592.856 470.836 593.113 471.062 593.382 471.239C593.649 471.413 593.917 471.528 594.187 471.583C594.456 471.638 594.722 471.634 594.984 471.57C595.243 471.502 595.49 471.363 595.725 471.153C595.96 470.942 596.125 470.711 596.219 470.461C596.315 470.205 596.349 469.94 596.323 469.666C596.298 469.392 596.213 469.113 596.068 468.829C595.921 468.543 595.725 468.262 595.478 467.987ZM596.32 467.232C596.681 467.635 596.955 468.044 597.142 468.461C597.325 468.874 597.421 469.281 597.428 469.682C597.436 470.083 597.352 470.472 597.178 470.848C597.004 471.219 596.739 471.564 596.382 471.885C596.025 472.205 595.653 472.432 595.265 472.564C594.875 472.694 594.481 472.734 594.084 472.683C593.686 472.633 593.291 472.494 592.9 472.267C592.506 472.036 592.129 471.72 591.767 471.317C591.412 470.921 591.142 470.516 590.958 470.103C590.774 469.689 590.679 469.282 590.672 468.881C590.664 468.48 590.748 468.094 590.921 467.724C591.093 467.35 591.357 467.003 591.713 466.682C592.07 466.362 592.444 466.137 592.834 466.007C593.224 465.872 593.618 465.829 594.016 465.88C594.414 465.93 594.808 466.069 595.2 466.296C595.591 466.524 595.964 466.835 596.32 467.232Z" fill="white"/>
<path d="M580.497 473.726L581.787 472.568L588.77 476.519L588.788 476.503L585.612 469.135L586.903 467.977L592.938 474.703L592.096 475.459L587.017 469.799L586.999 469.815L590.184 477.175L589.287 477.98L582.314 474.02L582.296 474.036L587.375 479.696L586.533 480.451L580.497 473.726Z" fill="white"/>
<path d="M580.527 484.046L581.484 483.188L582.379 484.186L581.422 485.043L580.527 484.046Z" fill="white"/>
<path d="M571.58 485.029L572.422 484.274L573.025 484.947L573.044 484.93C572.997 484.768 572.97 484.6 572.962 484.425C572.957 484.248 572.98 484.071 573.03 483.893C573.081 483.71 573.163 483.529 573.277 483.349C573.394 483.167 573.552 482.987 573.75 482.809C574.013 482.574 574.31 482.398 574.641 482.283C574.972 482.167 575.321 482.126 575.688 482.161C576.055 482.195 576.43 482.316 576.813 482.522C577.194 482.726 577.565 483.029 577.926 483.431C578.378 483.934 578.711 484.41 578.925 484.856C579.139 485.298 579.251 485.714 579.262 486.107C579.276 486.496 579.195 486.861 579.02 487.199C578.845 487.538 578.594 487.854 578.268 488.147C578.106 488.292 577.936 488.406 577.757 488.489C577.579 488.573 577.403 488.631 577.23 488.665C577.057 488.694 576.894 488.702 576.741 488.691C576.585 488.677 576.451 488.648 576.341 488.604L576.322 488.621L578.552 491.105L577.71 491.861L571.58 485.029ZM574.625 486.766C574.863 487.031 575.109 487.253 575.364 487.433C575.615 487.609 575.868 487.731 576.123 487.8C576.381 487.866 576.633 487.874 576.879 487.824C577.126 487.767 577.361 487.639 577.583 487.439C577.815 487.231 577.974 487.006 578.06 486.764C578.146 486.517 578.17 486.261 578.132 485.998C578.094 485.734 578.001 485.468 577.853 485.199C577.702 484.927 577.507 484.658 577.269 484.393C577.02 484.115 576.766 483.884 576.506 483.698C576.246 483.513 575.986 483.386 575.725 483.316C575.465 483.247 575.208 483.244 574.956 483.305C574.703 483.361 574.461 483.493 574.229 483.701C574.006 483.901 573.855 484.122 573.775 484.365C573.696 484.601 573.676 484.853 573.717 485.119C573.761 485.383 573.861 485.653 574.017 485.932C574.173 486.21 574.376 486.488 574.625 486.766Z" fill="white"/>
<path d="M1238.98 300.694L1238.47 299.771L1240.58 298.597L1239.93 297.414C1239.81 297.201 1239.7 297.017 1239.6 296.863C1239.51 296.71 1239.41 296.594 1239.29 296.513C1239.18 296.433 1239.05 296.393 1238.9 296.392C1238.75 296.395 1238.57 296.446 1238.35 296.546L1237.75 296.824C1237.73 296.83 1237.7 296.845 1237.65 296.869C1237.6 296.894 1237.53 296.92 1237.46 296.949C1237.38 296.976 1237.31 297.002 1237.22 297.028C1237.13 297.054 1237.05 297.073 1236.98 297.084L1236.42 296.071C1236.46 296.078 1236.5 296.083 1236.54 296.086C1236.59 296.091 1236.64 296.088 1236.71 296.076C1236.78 296.068 1236.87 296.047 1236.96 296.014C1237.07 295.984 1237.19 295.939 1237.34 295.878L1238.06 295.559C1238.25 295.479 1238.41 295.422 1238.54 295.385C1238.67 295.353 1238.78 295.341 1238.88 295.35C1238.99 295.361 1239.09 295.395 1239.18 295.453C1239.28 295.508 1239.38 295.585 1239.5 295.684C1239.39 294.997 1239.66 294.477 1240.3 294.122C1240.46 294.034 1240.61 293.973 1240.77 293.939C1240.93 293.903 1241.08 293.887 1241.22 293.891C1241.36 293.899 1241.5 293.921 1241.62 293.956C1241.75 293.993 1241.86 294.039 1241.96 294.092C1242.09 294.159 1242.2 294.244 1242.3 294.349C1242.41 294.452 1242.5 294.56 1242.59 294.674C1242.67 294.791 1242.75 294.909 1242.82 295.027C1242.89 295.145 1242.95 295.254 1243.01 295.354L1244.33 297.73L1238.98 300.694ZM1243 297.255L1242.23 295.857C1242.16 295.737 1242.1 295.635 1242.05 295.55C1242.01 295.464 1241.96 295.389 1241.92 295.326C1241.87 295.266 1241.83 295.215 1241.78 295.171C1241.74 295.127 1241.68 295.085 1241.62 295.045C1241.49 294.965 1241.34 294.93 1241.18 294.938C1241.02 294.95 1240.86 294.997 1240.71 295.078C1240.57 295.157 1240.46 295.246 1240.39 295.345C1240.31 295.442 1240.27 295.543 1240.24 295.648C1240.22 295.756 1240.21 295.863 1240.22 295.97C1240.24 296.079 1240.26 296.182 1240.3 296.281C1240.34 296.382 1240.38 296.476 1240.42 296.565C1240.47 296.653 1240.51 296.729 1240.54 296.792L1241.32 298.19L1243 297.255Z" fill="white"/>
<path d="M1237.15 288.571C1237.48 288.4 1237.79 288.309 1238.08 288.299C1238.37 288.287 1238.63 288.338 1238.88 288.454C1239.13 288.569 1239.35 288.742 1239.56 288.972C1239.77 289.203 1239.96 289.475 1240.14 289.788C1240.28 290.048 1240.39 290.314 1240.47 290.586C1240.56 290.862 1240.59 291.128 1240.58 291.384C1240.57 291.638 1240.5 291.875 1240.37 292.093C1240.25 292.313 1240.05 292.497 1239.78 292.647L1236.67 294.371C1236.59 294.419 1236.52 294.484 1236.49 294.566C1236.45 294.645 1236.46 294.737 1236.52 294.84C1236.55 294.887 1236.58 294.933 1236.61 294.979C1236.65 295.024 1236.69 295.07 1236.73 295.117L1236.09 295.469C1236.03 295.403 1235.97 295.337 1235.91 295.27C1235.85 295.206 1235.8 295.122 1235.74 295.019C1235.65 294.859 1235.59 294.714 1235.55 294.582C1235.51 294.454 1235.5 294.334 1235.52 294.221C1235.54 294.109 1235.59 294.005 1235.66 293.908C1235.73 293.81 1235.84 293.714 1235.98 293.621C1235.79 293.576 1235.61 293.52 1235.43 293.453C1235.26 293.384 1235.09 293.293 1234.92 293.181C1234.76 293.067 1234.6 292.925 1234.45 292.756C1234.3 292.589 1234.15 292.384 1234.02 292.141C1233.91 291.934 1233.83 291.715 1233.79 291.481C1233.74 291.251 1233.75 291.022 1233.79 290.794C1233.83 290.569 1233.93 290.357 1234.06 290.159C1234.2 289.958 1234.4 289.788 1234.66 289.648C1234.93 289.495 1235.2 289.41 1235.45 289.392C1235.7 289.373 1235.94 289.401 1236.15 289.477C1236.37 289.551 1236.57 289.664 1236.75 289.817C1236.93 289.969 1237.09 290.139 1237.22 290.326L1238.24 291.726C1238.34 291.86 1238.45 291.941 1238.59 291.969C1238.73 291.999 1238.91 291.956 1239.12 291.84C1239.44 291.661 1239.62 291.426 1239.64 291.135C1239.66 290.846 1239.57 290.504 1239.35 290.108C1239.12 289.702 1238.87 289.447 1238.58 289.343C1238.3 289.237 1237.99 289.266 1237.63 289.43L1237.15 288.571ZM1237.97 292.453C1237.87 292.41 1237.78 292.343 1237.68 292.253C1237.59 292.165 1237.49 292.063 1237.4 291.946C1237.3 291.829 1237.2 291.703 1237.1 291.568C1237.01 291.43 1236.91 291.294 1236.8 291.159C1236.69 291.005 1236.57 290.871 1236.45 290.755C1236.33 290.639 1236.21 290.549 1236.08 290.484C1235.95 290.42 1235.82 290.387 1235.69 290.386C1235.56 290.383 1235.43 290.418 1235.3 290.492C1235.15 290.577 1235.02 290.675 1234.93 290.786C1234.84 290.9 1234.78 291.021 1234.75 291.149C1234.72 291.28 1234.71 291.416 1234.74 291.558C1234.77 291.7 1234.82 291.843 1234.9 291.986C1234.95 292.076 1235.02 292.173 1235.1 292.279C1235.19 292.382 1235.29 292.484 1235.4 292.583C1235.51 292.682 1235.63 292.771 1235.76 292.851C1235.9 292.932 1236.04 292.992 1236.19 293.032C1236.34 293.072 1236.49 293.086 1236.65 293.074C1236.8 293.063 1236.95 293.014 1237.11 292.929L1237.97 292.453Z" fill="white"/>
<path d="M1236.7 285.864L1235.57 283.817L1234.26 284.488C1233.6 284.828 1233.03 285.078 1232.55 285.24C1232.07 285.4 1231.67 285.483 1231.32 285.489C1230.99 285.498 1230.71 285.435 1230.49 285.3C1230.27 285.164 1230.09 284.97 1229.95 284.717C1229.9 284.624 1229.87 284.534 1229.86 284.448C1229.85 284.366 1229.85 284.299 1229.86 284.246L1230.67 283.797C1230.69 283.955 1230.73 284.084 1230.78 284.183C1230.82 284.253 1230.87 284.313 1230.93 284.364C1230.99 284.417 1231.07 284.454 1231.17 284.474C1231.27 284.497 1231.39 284.5 1231.54 284.484C1231.69 284.465 1231.87 284.42 1232.09 284.348C1232.31 284.279 1232.56 284.179 1232.86 284.047C1233.15 283.918 1233.49 283.752 1233.88 283.548L1235.88 282.5L1238.01 286.339L1232.66 289.303L1232.15 288.385L1236.7 285.864Z" fill="white"/>
<path d="M1232.4 276.219L1232.91 277.138L1230.32 278.572L1234.41 279.839L1235.07 281.042L1231.32 279.84L1229.75 284.046L1229.09 282.863L1230.36 279.431L1229.42 279.07L1227.56 280.102L1227.05 279.183L1232.4 276.219Z" fill="white"/>
<path d="M1229.22 270.477L1229.73 271.395L1228.99 271.802L1229 271.822C1229.16 271.814 1229.32 271.824 1229.48 271.853C1229.64 271.885 1229.79 271.943 1229.94 272.025C1230.1 272.108 1230.25 272.221 1230.39 272.361C1230.53 272.505 1230.66 272.685 1230.78 272.902C1230.94 273.188 1231.03 273.493 1231.07 273.817C1231.1 274.141 1231.07 274.465 1230.96 274.79C1230.85 275.115 1230.67 275.429 1230.4 275.733C1230.14 276.036 1229.79 276.309 1229.35 276.552C1228.8 276.857 1228.3 277.06 1227.85 277.16C1227.41 277.263 1227.01 277.278 1226.65 277.206C1226.29 277.138 1225.98 276.989 1225.71 276.761C1225.44 276.532 1225.21 276.24 1225.01 275.884C1224.91 275.707 1224.84 275.529 1224.8 275.35C1224.77 275.172 1224.75 275 1224.75 274.836C1224.76 274.674 1224.79 274.525 1224.83 274.389C1224.88 274.25 1224.93 274.136 1224.99 274.044L1224.98 274.024L1222.27 275.527L1221.76 274.609L1229.22 270.477ZM1227.01 272.873C1226.72 273.033 1226.47 273.21 1226.26 273.403C1226.05 273.594 1225.88 273.798 1225.77 274.014C1225.65 274.234 1225.59 274.46 1225.59 274.694C1225.59 274.929 1225.66 275.168 1225.79 275.411C1225.93 275.664 1226.1 275.854 1226.3 275.982C1226.51 276.111 1226.74 276.186 1226.98 276.206C1227.23 276.226 1227.49 276.197 1227.76 276.119C1228.04 276.039 1228.32 275.919 1228.61 275.758C1228.92 275.59 1229.18 275.408 1229.4 275.211C1229.62 275.014 1229.79 274.805 1229.91 274.584C1230.02 274.363 1230.08 274.131 1230.08 273.89C1230.08 273.649 1230.01 273.403 1229.87 273.15C1229.74 272.907 1229.57 272.724 1229.36 272.601C1229.17 272.48 1228.94 272.411 1228.69 272.392C1228.45 272.377 1228.18 272.412 1227.89 272.495C1227.61 272.579 1227.32 272.705 1227.01 272.873Z" fill="white"/>
<path d="M1224.48 265.711C1224.81 265.54 1225.12 265.449 1225.41 265.439C1225.7 265.427 1225.96 265.478 1226.21 265.594C1226.46 265.709 1226.68 265.882 1226.89 266.112C1227.1 266.343 1227.29 266.615 1227.47 266.928C1227.61 267.188 1227.72 267.454 1227.8 267.726C1227.89 268.002 1227.92 268.268 1227.91 268.524C1227.9 268.778 1227.83 269.015 1227.7 269.233C1227.58 269.453 1227.38 269.638 1227.11 269.787L1224 271.511C1223.92 271.559 1223.85 271.624 1223.82 271.706C1223.78 271.785 1223.79 271.877 1223.85 271.98C1223.88 272.027 1223.91 272.073 1223.94 272.119C1223.98 272.164 1224.02 272.21 1224.06 272.258L1223.42 272.609C1223.36 272.544 1223.3 272.477 1223.24 272.41C1223.18 272.346 1223.13 272.262 1223.07 272.159C1222.98 271.999 1222.92 271.854 1222.88 271.722C1222.84 271.595 1222.83 271.474 1222.85 271.361C1222.87 271.249 1222.92 271.145 1222.99 271.048C1223.06 270.95 1223.17 270.854 1223.31 270.761C1223.12 270.717 1222.94 270.66 1222.76 270.593C1222.59 270.524 1222.42 270.433 1222.25 270.321C1222.09 270.207 1221.93 270.065 1221.78 269.896C1221.63 269.729 1221.48 269.524 1221.35 269.281C1221.24 269.074 1221.16 268.855 1221.12 268.621C1221.07 268.391 1221.08 268.162 1221.12 267.934C1221.16 267.709 1221.26 267.497 1221.39 267.299C1221.53 267.098 1221.73 266.928 1221.99 266.788C1222.26 266.635 1222.53 266.55 1222.78 266.532C1223.03 266.513 1223.27 266.541 1223.48 266.617C1223.7 266.691 1223.9 266.804 1224.08 266.957C1224.26 267.109 1224.42 267.279 1224.55 267.466L1225.57 268.866C1225.67 269 1225.78 269.081 1225.92 269.109C1226.06 269.139 1226.24 269.096 1226.45 268.98C1226.77 268.801 1226.95 268.566 1226.97 268.275C1226.99 267.986 1226.9 267.644 1226.68 267.248C1226.45 266.842 1226.2 266.587 1225.91 266.483C1225.63 266.377 1225.32 266.406 1224.96 266.57L1224.48 265.711ZM1225.3 269.593C1225.2 269.55 1225.11 269.483 1225.01 269.394C1224.92 269.305 1224.82 269.203 1224.73 269.086C1224.63 268.969 1224.53 268.843 1224.43 268.708C1224.34 268.57 1224.24 268.434 1224.13 268.299C1224.02 268.145 1223.9 268.011 1223.78 267.895C1223.66 267.779 1223.54 267.689 1223.41 267.624C1223.28 267.56 1223.15 267.527 1223.02 267.526C1222.89 267.523 1222.76 267.558 1222.63 267.632C1222.48 267.717 1222.35 267.815 1222.26 267.926C1222.17 268.041 1222.11 268.162 1222.08 268.289C1222.05 268.42 1222.05 268.556 1222.07 268.698C1222.1 268.84 1222.15 268.983 1222.23 269.126C1222.28 269.216 1222.35 269.313 1222.43 269.419C1222.52 269.522 1222.62 269.624 1222.73 269.723C1222.84 269.822 1222.96 269.911 1223.09 269.991C1223.23 270.072 1223.37 270.133 1223.52 270.172C1223.67 270.212 1223.82 270.226 1223.98 270.214C1224.13 270.203 1224.28 270.154 1224.44 270.069L1225.3 269.593Z" fill="white"/>
<path d="M1224.38 257.047L1227.16 262.07L1226.3 262.546L1224.06 258.502L1221.89 259.703L1223.03 261.75C1223.27 262.18 1223.42 262.58 1223.5 262.952C1223.57 263.323 1223.58 263.665 1223.51 263.978C1223.44 264.291 1223.29 264.572 1223.08 264.819C1222.87 265.07 1222.6 265.288 1222.27 265.472C1221.94 265.653 1221.62 265.765 1221.3 265.81C1220.98 265.852 1220.67 265.826 1220.37 265.732C1220.07 265.639 1219.79 265.476 1219.53 265.244C1219.27 265.015 1219.03 264.715 1218.83 264.346L1217.04 261.116L1224.38 257.047ZM1218.44 261.618L1219.61 263.74C1219.72 263.94 1219.85 264.113 1219.99 264.258C1220.13 264.407 1220.28 264.518 1220.45 264.589C1220.62 264.658 1220.81 264.682 1221.01 264.662C1221.22 264.643 1221.45 264.565 1221.69 264.429C1221.94 264.294 1222.12 264.142 1222.24 263.973C1222.37 263.808 1222.44 263.628 1222.47 263.432C1222.49 263.235 1222.47 263.025 1222.4 262.801C1222.34 262.578 1222.23 262.339 1222.09 262.086L1221.03 260.179L1218.44 261.618Z" fill="white"/>
<path d="M1215.03 254.93L1215.61 255.974L1214.52 256.577L1213.95 255.533L1215.03 254.93Z" fill="white"/>
<path d="M1217.12 250.544L1215.99 248.497L1214.68 249.168C1214.02 249.508 1213.45 249.759 1212.97 249.92C1212.5 250.08 1212.09 250.163 1211.75 250.169C1211.41 250.179 1211.13 250.116 1210.91 249.98C1210.69 249.845 1210.51 249.65 1210.37 249.397C1210.32 249.304 1210.29 249.214 1210.28 249.128C1210.27 249.046 1210.27 248.979 1210.28 248.926L1211.09 248.478C1211.11 248.635 1211.15 248.764 1211.21 248.864C1211.25 248.934 1211.29 248.994 1211.35 249.044C1211.41 249.098 1211.49 249.134 1211.59 249.154C1211.69 249.177 1211.81 249.18 1211.96 249.164C1212.11 249.145 1212.29 249.1 1212.51 249.028C1212.73 248.959 1212.99 248.859 1213.28 248.727C1213.57 248.599 1213.92 248.432 1214.31 248.228L1216.3 247.18L1218.43 251.02L1213.09 253.984L1212.58 253.065L1217.12 250.544Z" fill="white"/>
<path d="M1212.78 240.828L1213.34 241.836L1209.78 245.672L1209.79 245.692L1214.93 244.702L1215.49 245.711L1208.8 246.751C1208.46 246.803 1208.16 246.843 1207.91 246.871C1207.65 246.899 1207.43 246.911 1207.24 246.907C1207.05 246.905 1206.89 246.886 1206.75 246.849C1206.61 246.815 1206.49 246.761 1206.38 246.685C1206.28 246.615 1206.18 246.521 1206.09 246.404C1206 246.292 1205.91 246.154 1205.82 245.991C1205.75 245.858 1205.7 245.75 1205.67 245.666C1205.64 245.587 1205.61 245.515 1205.6 245.449L1206.43 244.989C1206.44 245.06 1206.47 245.15 1206.5 245.257C1206.53 245.365 1206.58 245.472 1206.64 245.578C1206.73 245.748 1206.85 245.862 1206.99 245.919C1207.13 245.981 1207.29 245.999 1207.47 245.972L1208.39 245.854L1212.78 240.828Z" fill="white"/>
<path d="M1471.39 140.555H1411.14C1408.4 140.555 1406.19 142.769 1406.19 145.501V227.338C1406.19 230.069 1408.4 232.284 1411.14 232.284H1471.39C1474.12 232.284 1476.34 230.069 1476.34 227.338V145.501C1476.34 142.769 1474.12 140.555 1471.39 140.555Z" stroke="#333333" stroke-width="0.899306" stroke-dasharray="1.8 1.8"/>
<path d="M598.893 770.695H598.893C592.576 770.695 587.455 775.816 587.455 782.133V782.204C587.455 788.521 592.576 793.642 598.893 793.642H598.893C605.21 793.642 610.331 788.521 610.331 782.204V782.133C610.331 775.816 605.21 770.695 598.893 770.695Z" fill="#50A8D3"/>
<path d="M600.235 777.891H603.137V785.549H601.268V779.387H601.24L599.799 785.549H597.987L596.553 779.387H596.518V785.549H594.649V777.891H597.642L598.935 783.448H598.97L600.235 777.891Z" fill="white"/>
<path d="M687.46 785.389H686.323V782.783H684.866C684.604 782.783 684.374 782.789 684.177 782.801C683.985 782.809 683.821 782.846 683.686 782.912C683.55 782.977 683.444 783.08 683.366 783.219C683.292 783.358 683.245 783.557 683.225 783.815L683.175 784.522C683.171 784.543 683.167 784.584 683.163 784.645C683.159 784.707 683.151 784.781 683.138 784.867C683.126 784.949 683.11 785.037 683.089 785.131C683.069 785.225 683.044 785.311 683.016 785.389H681.768C681.796 785.352 681.823 785.315 681.847 785.279C681.876 785.238 681.903 785.182 681.927 785.113C681.956 785.043 681.981 784.953 682.001 784.842C682.026 784.731 682.048 784.59 682.069 784.418L682.143 783.576C682.167 783.354 682.196 783.174 682.229 783.035C682.266 782.895 682.315 782.781 682.376 782.69C682.442 782.596 682.526 782.52 682.628 782.463C682.731 782.402 682.86 782.34 683.016 782.279C682.311 782.024 681.958 781.504 681.958 780.717C681.958 780.52 681.983 780.34 682.032 780.176C682.081 780.008 682.145 779.858 682.223 779.727C682.304 779.596 682.395 779.481 682.493 779.383C682.595 779.281 682.698 779.197 682.8 779.131C682.927 779.049 683.067 778.988 683.218 778.947C683.37 778.901 683.522 778.869 683.673 778.848C683.829 778.828 683.981 778.815 684.128 778.811C684.276 778.807 684.411 778.805 684.534 778.805H687.46V785.389ZM686.323 779.801H684.602C684.454 779.801 684.327 779.803 684.22 779.807C684.114 779.807 684.02 779.811 683.938 779.82C683.86 779.828 683.788 779.842 683.723 779.863C683.657 779.883 683.589 779.912 683.52 779.949C683.376 780.031 683.266 780.151 683.188 780.311C683.114 780.471 683.077 780.641 683.077 780.822C683.077 780.998 683.104 781.147 683.157 781.27C683.21 781.389 683.28 781.488 683.366 781.565C683.456 781.643 683.554 781.705 683.661 781.75C683.772 781.791 683.882 781.822 683.993 781.842C684.108 781.858 684.218 781.869 684.325 781.873C684.432 781.877 684.524 781.879 684.602 781.879H686.323V779.801Z" fill="white"/>
<path d="M675.086 780.778C675.098 780.377 675.174 780.039 675.313 779.764C675.453 779.485 675.641 779.26 675.879 779.088C676.117 778.916 676.397 778.793 676.721 778.719C677.049 778.641 677.406 778.602 677.791 778.602C678.11 778.602 678.42 778.635 678.719 778.7C679.022 778.766 679.291 778.873 679.524 779.02C679.758 779.164 679.944 779.352 680.084 779.586C680.227 779.815 680.299 780.096 680.299 780.428V784.258C680.299 784.364 680.328 784.457 680.385 784.534C680.442 784.608 680.535 784.645 680.662 784.645C680.719 784.645 680.778 784.641 680.84 784.633C680.901 784.621 680.965 784.608 681.031 784.596V785.377C680.936 785.401 680.842 785.424 680.748 785.444C680.658 785.465 680.549 785.475 680.422 785.475C680.225 785.475 680.055 785.459 679.912 785.426C679.772 785.393 679.653 785.34 679.555 785.266C679.461 785.188 679.387 785.09 679.334 784.971C679.281 784.848 679.246 784.698 679.229 784.522C679.09 784.674 678.942 784.815 678.787 784.946C678.631 785.073 678.457 785.186 678.264 785.284C678.071 785.379 677.856 785.453 677.619 785.506C677.381 785.563 677.112 785.592 676.813 785.592C676.559 785.592 676.311 785.551 676.069 785.469C675.832 785.387 675.617 785.266 675.424 785.106C675.235 784.946 675.084 784.75 674.969 784.516C674.854 784.278 674.797 784.004 674.797 783.692C674.797 783.352 674.854 783.059 674.969 782.813C675.084 782.563 675.233 782.356 675.418 782.192C675.602 782.024 675.813 781.895 676.051 781.805C676.289 781.715 676.53 781.655 676.776 781.627L678.627 781.399C678.803 781.379 678.94 781.311 679.039 781.196C679.141 781.077 679.192 780.889 679.192 780.631C679.192 780.233 679.061 779.948 678.799 779.776C678.541 779.6 678.168 779.512 677.68 779.512C677.18 779.512 676.807 779.618 676.561 779.832C676.315 780.041 676.176 780.356 676.143 780.778H675.086ZM679.168 782.039C679.078 782.104 678.965 782.159 678.83 782.205C678.699 782.246 678.553 782.28 678.393 782.309C678.233 782.338 678.063 782.364 677.883 782.389C677.703 782.409 677.522 782.432 677.342 782.457C677.137 782.485 676.949 782.526 676.776 782.58C676.604 782.633 676.455 782.702 676.328 782.789C676.201 782.875 676.102 782.979 676.033 783.102C675.963 783.221 675.928 783.362 675.928 783.526C675.928 783.715 675.957 783.881 676.014 784.024C676.076 784.168 676.158 784.289 676.26 784.387C676.367 784.485 676.494 784.559 676.641 784.608C676.789 784.657 676.951 784.682 677.127 784.682C677.237 784.682 677.365 784.67 677.508 784.645C677.651 784.616 677.799 784.575 677.951 784.522C678.102 784.469 678.25 784.401 678.393 784.319C678.541 784.233 678.672 784.131 678.787 784.012C678.901 783.893 678.994 783.758 679.063 783.606C679.133 783.455 679.168 783.284 679.168 783.096V782.039Z" fill="white"/>
<path d="M668.2 778.805H669.331V781.99L672.657 778.805H674.139L671.047 781.713L674.188 785.389H672.731L670.161 782.402L669.331 783.096V785.389H668.2V778.805Z" fill="white"/>
<path d="M667.081 783.071C667.065 783.231 667.032 783.405 666.983 783.594C666.938 783.782 666.87 783.971 666.78 784.159C666.69 784.344 666.573 784.522 666.43 784.694C666.29 784.866 666.118 785.02 665.913 785.155C665.712 785.287 665.475 785.391 665.2 785.469C664.925 785.551 664.612 785.592 664.259 785.592C664.067 785.592 663.864 785.567 663.651 785.518C663.438 785.473 663.229 785.395 663.024 785.284C662.823 785.174 662.63 785.032 662.446 784.86C662.266 784.684 662.106 784.467 661.966 784.209C661.831 783.95 661.722 783.651 661.641 783.311C661.559 782.967 661.518 782.573 661.518 782.131C661.518 781.586 661.595 781.096 661.751 780.661C661.907 780.223 662.114 779.852 662.372 779.549C662.634 779.245 662.938 779.012 663.282 778.848C663.63 778.684 663.995 778.602 664.376 778.602C664.72 778.602 665.024 778.639 665.286 778.713C665.552 778.786 665.784 778.885 665.981 779.008C666.177 779.131 666.343 779.274 666.479 779.438C666.614 779.598 666.723 779.768 666.805 779.948C666.891 780.125 666.954 780.305 666.995 780.489C667.04 780.674 667.069 780.85 667.081 781.018H666.024C665.966 780.571 665.811 780.221 665.557 779.967C665.307 779.713 664.954 779.586 664.499 779.586C664.188 779.586 663.915 779.649 663.682 779.776C663.452 779.903 663.259 780.082 663.104 780.311C662.952 780.536 662.837 780.811 662.759 781.135C662.686 781.455 662.649 781.807 662.649 782.192C662.649 782.627 662.69 783.002 662.772 783.317C662.854 783.629 662.97 783.887 663.122 784.092C663.274 784.293 663.458 784.442 663.675 784.541C663.897 784.635 664.147 784.682 664.425 784.682C664.622 784.682 664.809 784.647 664.985 784.578C665.161 784.504 665.319 784.399 665.458 784.264C665.598 784.125 665.716 783.955 665.815 783.754C665.913 783.553 665.983 783.325 666.024 783.071H667.081Z" fill="white"/>
<path d="M654.835 778.805H655.966V779.709H655.991C656.064 779.557 656.157 779.414 656.267 779.278C656.382 779.143 656.517 779.026 656.673 778.928C656.833 778.825 657.015 778.745 657.22 778.688C657.429 778.631 657.667 778.602 657.933 778.602C658.286 778.602 658.624 778.67 658.948 778.805C659.271 778.94 659.558 779.143 659.808 779.414C660.058 779.684 660.257 780.024 660.405 780.434C660.552 780.84 660.626 781.313 660.626 781.854C660.626 782.53 660.556 783.106 660.417 783.582C660.282 784.053 660.087 784.438 659.833 784.737C659.583 785.037 659.28 785.254 658.923 785.389C658.567 785.524 658.169 785.592 657.73 785.592C657.513 785.592 657.31 785.563 657.122 785.506C656.933 785.448 656.763 785.375 656.612 785.284C656.464 785.19 656.337 785.088 656.23 784.977C656.124 784.862 656.044 784.752 655.991 784.645H655.966V787.983H654.835V778.805ZM655.942 782.131C655.942 782.487 655.976 782.817 656.046 783.121C656.116 783.42 656.222 783.68 656.366 783.901C656.513 784.123 656.696 784.297 656.913 784.424C657.134 784.547 657.394 784.608 657.694 784.608C658.005 784.608 658.274 784.547 658.499 784.424C658.728 784.297 658.917 784.123 659.065 783.901C659.212 783.68 659.321 783.42 659.39 783.121C659.46 782.817 659.495 782.487 659.495 782.131C659.495 781.758 659.46 781.416 659.39 781.104C659.321 780.793 659.212 780.524 659.065 780.299C658.917 780.073 658.728 779.899 658.499 779.776C658.274 779.649 658.005 779.586 657.694 779.586C657.394 779.586 657.134 779.649 656.913 779.776C656.696 779.899 656.513 780.073 656.366 780.299C656.222 780.524 656.116 780.793 656.046 781.104C655.976 781.416 655.942 781.758 655.942 782.131Z" fill="white"/>
<path d="M653.495 783.287C653.449 783.573 653.351 783.854 653.199 784.129C653.048 784.403 652.849 784.649 652.603 784.866C652.357 785.084 652.066 785.258 651.73 785.389C651.398 785.524 651.029 785.592 650.624 785.592C650.181 785.592 649.771 785.52 649.394 785.377C649.021 785.229 648.697 785.01 648.423 784.719C648.152 784.424 647.939 784.055 647.783 783.612C647.628 783.17 647.55 782.649 647.55 782.051C647.55 781.649 647.593 781.287 647.679 780.963C647.769 780.635 647.888 780.344 648.035 780.09C648.187 779.832 648.361 779.61 648.558 779.426C648.755 779.237 648.962 779.084 649.179 778.965C649.4 778.842 649.626 778.752 649.855 778.694C650.085 778.633 650.306 778.602 650.519 778.602C650.97 778.602 651.382 778.67 651.755 778.805C652.128 778.94 652.447 779.147 652.714 779.426C652.984 779.7 653.193 780.047 653.341 780.465C653.492 780.879 653.568 781.366 653.568 781.928V782.493H648.755C648.759 782.813 648.804 783.104 648.89 783.366C648.976 783.625 649.099 783.846 649.259 784.03C649.419 784.215 649.611 784.358 649.837 784.461C650.066 784.559 650.324 784.608 650.611 784.608C650.902 784.608 651.148 784.567 651.349 784.485C651.55 784.403 651.718 784.299 651.853 784.172C651.988 784.045 652.097 783.903 652.179 783.748C652.265 783.592 652.337 783.438 652.394 783.287H653.495ZM652.431 781.59C652.423 781.27 652.374 780.985 652.283 780.735C652.197 780.485 652.074 780.276 651.915 780.108C651.759 779.936 651.57 779.807 651.349 779.721C651.128 779.631 650.882 779.586 650.611 779.586C650.353 779.586 650.115 779.637 649.898 779.739C649.681 779.838 649.49 779.977 649.326 780.157C649.163 780.334 649.031 780.545 648.933 780.791C648.835 781.032 648.775 781.299 648.755 781.59H652.431Z" fill="white"/>
<path d="M640.88 778.805H642.011V781.461H645.085V778.805H646.222V785.389H645.085V782.445H642.011V785.389H640.88V778.805Z" fill="white"/>
<path d="M638.47 782.088C638.47 781.723 638.429 781.389 638.347 781.086C638.265 780.778 638.142 780.514 637.978 780.293C637.814 780.071 637.611 779.899 637.37 779.776C637.132 779.649 636.855 779.586 636.54 779.586C636.224 779.586 635.948 779.649 635.71 779.776C635.472 779.899 635.271 780.071 635.107 780.293C634.943 780.514 634.82 780.778 634.738 781.086C634.657 781.389 634.616 781.723 634.616 782.088C634.616 782.457 634.657 782.797 634.738 783.108C634.82 783.416 634.943 783.68 635.107 783.901C635.271 784.123 635.472 784.297 635.71 784.424C635.948 784.547 636.224 784.608 636.54 784.608C636.855 784.608 637.132 784.547 637.37 784.424C637.611 784.297 637.814 784.123 637.978 783.901C638.142 783.68 638.265 783.416 638.347 783.108C638.429 782.797 638.47 782.457 638.47 782.088ZM639.601 782.088C639.601 782.629 639.532 783.116 639.392 783.551C639.253 783.981 639.052 784.348 638.79 784.651C638.527 784.955 638.206 785.188 637.825 785.352C637.448 785.512 637.019 785.592 636.54 785.592C636.06 785.592 635.632 785.512 635.255 785.352C634.878 785.188 634.558 784.955 634.296 784.651C634.034 784.348 633.833 783.981 633.693 783.551C633.554 783.116 633.484 782.629 633.484 782.088C633.484 781.555 633.554 781.073 633.693 780.643C633.833 780.213 634.034 779.846 634.296 779.543C634.558 779.239 634.878 779.008 635.255 778.848C635.632 778.684 636.06 778.602 636.54 778.602C637.019 778.602 637.448 778.684 637.825 778.848C638.206 779.008 638.527 779.239 638.79 779.543C639.052 779.846 639.253 780.213 639.392 780.643C639.532 781.073 639.601 781.555 639.601 782.088Z" fill="white"/>
<path d="M626.52 778.805H627.651V783.852H627.674L630.909 778.805H632.206V785.389H631.068V780.342H631.044L627.817 785.389H626.52V778.805Z" fill="white"/>
<path d="M617.525 776.352H624.749V785.389H623.538V777.409H618.73V785.389H617.525V776.352Z" fill="white"/>
</g>
<path d="M1780 6H180V48H1780V6Z" fill="url(#paint0_linear_544_2)"/>
<path d="M180 6L180 828H360L360 6H180Z" fill="url(#paint1_linear_544_2)"/>
<path d="M675 599C676.657 599 678 597.657 678 596C678 594.343 676.657 593 675 593C673.343 593 672 594.343 672 596C672 597.657 673.343 599 675 599Z" fill="white"/>
<path d="M1341 287C1342.66 287 1344 285.657 1344 284C1344 282.343 1342.66 281 1341 281C1339.34 281 1338 282.343 1338 284C1338 285.657 1339.34 287 1341 287Z" fill="white"/>
<path d="M1369 203C1370.66 203 1372 201.657 1372 200C1372 198.343 1370.66 197 1369 197C1367.34 197 1366 198.343 1366 200C1366 201.657 1367.34 203 1369 203Z" fill="white"/>
<path d="M1363 254C1364.66 254 1366 252.657 1366 251C1366 249.343 1364.66 248 1363 248C1361.34 248 1360 249.343 1360 251C1360 252.657 1361.34 254 1363 254Z" fill="white"/>
<a xlink:href="<? echo JURI::root(); ?>obiekti/konstruktor">
<path d="M696.984 514.731L622.997 554.07C621.342 554.951 620.673 556.929 621.502 558.489L626.76 568.378C627.59 569.939 629.605 570.49 631.26 569.61L705.247 530.271C706.902 529.39 707.572 527.412 706.742 525.852L701.484 515.962C700.654 514.402 698.64 513.851 696.984 514.731Z" fill="white"/>
<path d="M628.807 555.57L631.689 557.617L635.056 556.4L633.947 559.776L636.112 562.559L632.544 562.599L630.515 565.535L629.419 562.183L626 561.216L628.892 559.104L628.807 555.57Z" fill="#009FE3"/>
<path d="M637.856 552.656L641.233 558.913L639.944 559.608L636.567 553.352L637.856 552.656ZM641.543 550.667L641.128 555.635L639.551 556.486L638.769 555.426L639.822 554.858L639.979 551.511L641.543 550.667ZM643.592 557.64L640.329 555.788L640.727 554.387L645.122 556.814L643.592 557.64ZM648.863 550.567L649.023 550.863C649.28 551.339 649.446 551.8 649.521 552.248C649.596 552.696 649.588 553.116 649.497 553.509C649.404 553.899 649.233 554.253 648.982 554.57C648.734 554.885 648.412 555.149 648.017 555.362C647.625 555.574 647.227 555.698 646.825 555.734C646.425 555.768 646.036 555.718 645.656 555.582C645.274 555.444 644.915 555.222 644.58 554.915C644.247 554.606 643.952 554.214 643.695 553.739L643.535 553.442C643.277 552.964 643.111 552.502 643.037 552.057C642.962 551.61 642.97 551.189 643.061 550.796C643.155 550.401 643.326 550.046 643.574 549.731C643.825 549.415 644.147 549.151 644.539 548.939C644.934 548.725 645.332 548.601 645.731 548.567C646.133 548.531 646.524 548.583 646.903 548.723C647.284 548.861 647.641 549.084 647.974 549.393C648.309 549.697 648.605 550.088 648.863 550.567ZM647.721 551.566L647.557 551.261C647.377 550.928 647.189 550.652 646.993 550.433C646.797 550.213 646.594 550.049 646.384 549.941C646.173 549.832 645.961 549.78 645.745 549.786C645.528 549.788 645.311 549.848 645.093 549.966C644.876 550.083 644.706 550.232 644.585 550.412C644.465 550.588 644.393 550.793 644.368 551.028C644.347 551.262 644.374 551.521 644.45 551.806C644.525 552.09 644.653 552.399 644.832 552.731L644.997 553.036C645.175 553.365 645.363 553.641 645.56 553.864C645.757 554.084 645.961 554.249 646.172 554.36C646.383 554.469 646.596 554.522 646.813 554.519C647.03 554.517 647.247 554.457 647.465 554.34C647.683 554.222 647.852 554.073 647.973 553.893C648.094 553.713 648.166 553.506 648.188 553.273C648.208 553.036 648.18 552.776 648.104 552.491C648.027 552.204 647.899 551.895 647.721 551.566ZM653.729 547.38L654.272 548.385L651.006 550.148L650.464 549.142L653.729 547.38ZM649.471 546.388L652.848 552.644L651.559 553.34L648.182 547.084L649.471 546.388ZM653.274 544.335L656.65 550.592L655.366 551.285L651.989 545.029L653.274 544.335ZM660.278 545.954L661.563 545.26C661.765 545.695 661.85 546.132 661.82 546.57C661.793 547.006 661.646 547.415 661.378 547.796C661.113 548.176 660.724 548.504 660.212 548.781C659.811 548.997 659.414 549.122 659.022 549.156C658.628 549.188 658.248 549.134 657.881 548.995C657.517 548.855 657.176 548.632 656.859 548.326C656.542 548.02 656.26 547.638 656.013 547.179L655.779 546.745C655.531 546.287 655.368 545.841 655.289 545.406C655.211 544.967 655.215 544.556 655.3 544.174C655.389 543.789 655.554 543.441 655.796 543.129C656.039 542.817 656.356 542.555 656.748 542.343C657.27 542.062 657.761 541.919 658.221 541.915C658.684 541.909 659.104 542.019 659.481 542.245C659.861 542.469 660.185 542.782 660.454 543.184L659.165 543.88C659.014 543.636 658.849 543.449 658.669 543.321C658.487 543.19 658.285 543.127 658.062 543.133C657.841 543.134 657.587 543.211 657.3 543.366C657.086 543.482 656.92 543.623 656.802 543.79C656.685 543.957 656.616 544.151 656.596 544.373C656.575 544.595 656.605 544.846 656.685 545.124C656.766 545.399 656.896 545.702 657.076 546.034L657.315 546.477C657.489 546.8 657.668 547.072 657.849 547.292C658.029 547.51 658.215 547.676 658.407 547.791C658.599 547.901 658.799 547.956 659.006 547.955C659.214 547.95 659.433 547.886 659.662 547.762C659.931 547.617 660.13 547.454 660.258 547.274C660.387 547.094 660.451 546.894 660.452 546.676C660.455 546.456 660.397 546.215 660.278 545.954ZM662.821 539.182L666.198 545.439L664.913 546.132L661.537 539.876L662.821 539.182ZM664.746 538.143L665.291 539.153L660.187 541.908L659.642 540.898L664.746 538.143ZM670.091 540.458L668.496 541.318L667.954 540.313L669.548 539.452C669.794 539.319 669.973 539.171 670.085 539.007C670.194 538.841 670.246 538.665 670.238 538.48C670.231 538.296 670.178 538.112 670.079 537.928C669.979 537.742 669.849 537.588 669.691 537.466C669.533 537.345 669.35 537.277 669.143 537.263C668.936 537.249 668.709 537.309 668.463 537.441L667.315 538.061L670.147 543.307L668.858 544.003L665.481 537.747L667.918 536.432C668.407 536.167 668.875 536.03 669.32 536.019C669.767 536.003 670.167 536.1 670.52 536.309C670.873 536.518 671.157 536.821 671.372 537.219C671.59 537.623 671.686 538.023 671.659 538.419C671.632 538.814 671.486 539.187 671.22 539.538C670.957 539.887 670.58 540.194 670.091 540.458ZM675.269 537.613L674.655 532.795L676.043 532.046L676.622 538.248C676.64 538.46 676.643 538.671 676.63 538.881C676.619 539.087 676.581 539.287 676.516 539.481C676.449 539.673 676.343 539.854 676.199 540.024C676.052 540.192 675.852 540.345 675.597 540.482C675.534 540.516 675.456 540.557 675.363 540.603C675.269 540.65 675.194 540.685 675.136 540.709L674.585 539.708C674.624 539.698 674.682 539.674 674.758 539.637C674.832 539.597 674.887 539.567 674.921 539.549C675.09 539.458 675.21 539.361 675.281 539.26C675.352 539.159 675.393 539.048 675.402 538.929C675.413 538.804 675.408 538.668 675.387 538.52L675.269 537.613ZM672.098 534.175L675.197 536.503L676.364 537.71L675.415 538.244L670.715 534.922L672.098 534.175ZM678.007 530.986L681.383 537.243L680.094 537.938L676.718 531.682L678.007 530.986ZM681.693 528.997L681.279 533.965L679.702 534.816L678.919 533.756L679.972 533.188L680.129 529.841L681.693 528.997ZM683.742 535.969L680.48 534.118L680.877 532.716L685.272 535.144L683.742 535.969ZM685.2 527.104L688.576 533.36L687.292 534.054L683.915 527.798L685.2 527.104ZM687.125 526.065L687.67 527.075L682.565 529.83L682.02 528.82L687.125 526.065ZM694.488 525.942L694.648 526.238C694.905 526.714 695.07 527.176 695.146 527.623C695.221 528.071 695.213 528.491 695.122 528.885C695.029 529.275 694.857 529.628 694.606 529.945C694.359 530.26 694.037 530.524 693.642 530.738C693.249 530.949 692.852 531.073 692.449 531.109C692.05 531.144 691.66 531.093 691.28 530.958C690.899 530.82 690.54 530.597 690.204 530.29C689.871 529.982 689.576 529.59 689.32 529.114L689.16 528.818C688.901 528.339 688.736 527.878 688.662 527.433C688.587 526.985 688.595 526.565 688.686 526.171C688.78 525.777 688.951 525.422 689.199 525.107C689.45 524.79 689.771 524.526 690.164 524.314C690.559 524.101 690.956 523.977 691.356 523.943C691.758 523.907 692.149 523.959 692.527 524.098C692.909 524.236 693.266 524.46 693.599 524.768C693.933 525.072 694.23 525.464 694.488 525.942ZM693.346 526.941L693.181 526.636C693.002 526.304 692.814 526.028 692.618 525.808C692.422 525.589 692.218 525.424 692.008 525.316C691.798 525.207 691.585 525.156 691.37 525.161C691.153 525.164 690.936 525.224 690.718 525.341C690.5 525.459 690.331 525.607 690.21 525.787C690.09 525.963 690.018 526.168 689.993 526.404C689.971 526.637 689.998 526.897 690.074 527.181C690.15 527.466 690.278 527.774 690.457 528.106L690.622 528.411C690.799 528.741 690.987 529.017 691.185 529.239C691.381 529.459 691.585 529.624 691.797 529.736C692.007 529.844 692.221 529.897 692.438 529.895C692.655 529.892 692.872 529.832 693.09 529.715C693.307 529.597 693.477 529.449 693.598 529.269C693.719 529.089 693.79 528.882 693.812 528.648C693.832 528.411 693.805 528.151 693.729 527.866C693.651 527.579 693.524 527.271 693.346 526.941ZM698.416 525.17L696.822 526.031L696.279 525.025L697.873 524.165C698.12 524.032 698.298 523.883 698.41 523.72C698.52 523.553 698.571 523.377 698.564 523.193C698.557 523.008 698.503 522.824 698.404 522.641C698.304 522.454 698.175 522.3 698.016 522.179C697.858 522.057 697.676 521.989 697.468 521.975C697.261 521.961 697.034 522.021 696.788 522.154L695.641 522.773L698.472 528.019L697.183 528.715L693.806 522.459L696.243 521.144C696.733 520.88 697.2 520.742 697.646 520.731C698.092 520.715 698.492 520.812 698.845 521.021C699.199 521.23 699.483 521.533 699.697 521.932C699.915 522.336 700.011 522.735 699.984 523.131C699.957 523.526 699.811 523.899 699.545 524.25C699.282 524.599 698.906 524.906 698.416 525.17Z" fill="#009FE3"/>
</a>
<a xlink:href="<? echo JURI::root(); ?>obiekti/zvezda">
<path d="M639.845 560.772L702.76 526.815L702.992 527.245L640.077 561.201L639.845 560.772Z" fill="#009FE3"/>
<rect fill="black" fill-opacity="0" y="0.140625" width="71.4941" height="11.7188"/>
<path d="M1339.11 214.871L1284.71 242.59C1283.77 243.071 1283.65 244.737 1284.45 246.312L1290.09 257.375C1290.89 258.95 1292.31 259.836 1293.25 259.355L1347.65 231.636C1348.6 231.155 1348.71 229.489 1347.91 227.914L1342.27 216.851C1341.47 215.276 1340.05 214.39 1339.11 214.871Z" fill="white"/>
<path d="M1292.9 243L1295.75 245.097L1299.14 243.939L1297.97 247.295L1300.09 250.115L1296.52 250.093L1294.44 252.993L1293.4 249.623L1290 248.596L1292.93 246.535L1292.9 243Z" fill="#009FE3"/>
<path d="M1306.47 241.126L1305.5 241.639L1305.13 240.951L1305.91 240.543C1306.14 240.424 1306.31 240.292 1306.41 240.149C1306.52 240.003 1306.57 239.848 1306.56 239.683C1306.56 239.519 1306.52 239.348 1306.42 239.173C1306.35 239.028 1306.24 238.915 1306.1 238.834C1305.97 238.75 1305.8 238.713 1305.61 238.721C1305.42 238.726 1305.21 238.791 1304.97 238.915C1304.79 239.008 1304.65 239.126 1304.53 239.266C1304.42 239.407 1304.35 239.557 1304.32 239.718C1304.29 239.876 1304.32 240.035 1304.41 240.197L1303.12 240.875C1302.97 240.598 1302.9 240.319 1302.9 240.038C1302.91 239.753 1302.97 239.479 1303.1 239.217C1303.23 238.951 1303.41 238.706 1303.64 238.482C1303.87 238.257 1304.14 238.066 1304.44 237.907C1304.8 237.721 1305.14 237.592 1305.46 237.52C1305.79 237.446 1306.09 237.43 1306.38 237.472C1306.66 237.515 1306.91 237.618 1307.14 237.783C1307.37 237.947 1307.56 238.176 1307.71 238.47C1307.82 238.687 1307.88 238.916 1307.88 239.157C1307.88 239.399 1307.83 239.64 1307.73 239.879C1307.62 240.118 1307.46 240.346 1307.25 240.563C1307.04 240.777 1306.78 240.965 1306.47 241.126ZM1305.3 241.263L1306.28 240.75C1306.62 240.57 1306.94 240.447 1307.24 240.38C1307.55 240.311 1307.83 240.298 1308.09 240.339C1308.35 240.379 1308.58 240.477 1308.78 240.632C1308.99 240.782 1309.16 240.988 1309.29 241.251C1309.45 241.545 1309.53 241.837 1309.52 242.129C1309.53 242.418 1309.46 242.7 1309.32 242.973C1309.19 243.245 1308.99 243.499 1308.74 243.736C1308.49 243.971 1308.19 244.181 1307.83 244.367C1307.55 244.515 1307.25 244.628 1306.93 244.706C1306.62 244.78 1306.3 244.804 1306 244.776C1305.7 244.749 1305.41 244.655 1305.16 244.496C1304.9 244.336 1304.69 244.095 1304.52 243.772L1305.82 243.089C1305.9 243.242 1306.02 243.359 1306.17 243.439C1306.33 243.516 1306.51 243.55 1306.7 243.542C1306.9 243.531 1307.1 243.471 1307.3 243.364C1307.54 243.239 1307.73 243.095 1307.86 242.932C1307.99 242.768 1308.06 242.598 1308.08 242.423C1308.1 242.244 1308.07 242.075 1307.98 241.916C1307.9 241.746 1307.8 241.614 1307.69 241.52C1307.58 241.426 1307.46 241.365 1307.33 241.337C1307.2 241.306 1307.06 241.308 1306.91 241.343C1306.76 241.376 1306.6 241.438 1306.43 241.529L1305.65 241.937L1305.3 241.263ZM1312.19 238.451L1310.58 239.299L1310.1 238.413L1311.46 237.701C1311.7 237.575 1311.88 237.442 1312 237.302C1312.12 237.158 1312.18 237.008 1312.2 236.85C1312.21 236.688 1312.17 236.521 1312.08 236.348C1311.98 236.152 1311.86 236.013 1311.72 235.931C1311.59 235.848 1311.43 235.82 1311.24 235.847C1311.06 235.872 1310.85 235.948 1310.61 236.075L1309.71 236.547L1312.48 241.827L1311.18 242.507L1307.88 236.211L1310.07 235.059C1310.44 234.867 1310.78 234.73 1311.11 234.648C1311.44 234.564 1311.74 234.54 1312.01 234.576C1312.29 234.611 1312.54 234.709 1312.76 234.869C1312.98 235.027 1313.16 235.252 1313.32 235.546C1313.45 235.806 1313.52 236.076 1313.52 236.357C1313.52 236.637 1313.43 236.911 1313.25 237.181C1313.07 237.45 1312.79 237.696 1312.39 237.921L1312.19 238.451ZM1313.59 241.244L1311.67 242.248L1311.65 240.971L1313.06 240.232C1313.28 240.112 1313.45 239.979 1313.56 239.831C1313.66 239.681 1313.72 239.524 1313.72 239.361C1313.72 239.197 1313.68 239.034 1313.59 238.869C1313.5 238.685 1313.38 238.542 1313.25 238.439C1313.11 238.336 1312.96 238.283 1312.79 238.282C1312.61 238.278 1312.42 238.335 1312.19 238.451L1310.94 239.107L1310.49 238.211L1312.04 237.395L1312.52 237.588C1312.9 237.382 1313.25 237.288 1313.56 237.306C1313.86 237.321 1314.13 237.411 1314.35 237.577C1314.58 237.741 1314.76 237.951 1314.89 238.204C1315.1 238.608 1315.19 238.994 1315.16 239.363C1315.13 239.729 1314.98 240.071 1314.71 240.387C1314.45 240.703 1314.07 240.988 1313.59 241.244ZM1320.53 236.312L1321.06 237.324L1317.71 239.082L1317.18 238.07L1320.53 236.312ZM1314.83 232.564L1318.13 238.86L1316.83 239.54L1313.53 233.244L1314.83 232.564ZM1318.66 233.822L1319.18 234.808L1316.27 236.336L1315.75 235.35L1318.66 233.822ZM1317.75 231.031L1318.28 232.047L1314.94 233.802L1314.4 232.786L1317.75 231.031ZM1322.58 232.675L1321.61 233.188L1321.25 232.5L1322.02 232.092C1322.25 231.973 1322.42 231.841 1322.52 231.698C1322.63 231.552 1322.68 231.397 1322.68 231.232C1322.67 231.068 1322.63 230.897 1322.54 230.722C1322.46 230.577 1322.35 230.464 1322.21 230.383C1322.08 230.299 1321.92 230.262 1321.73 230.27C1321.53 230.275 1321.32 230.34 1321.08 230.464C1320.9 230.557 1320.76 230.675 1320.64 230.815C1320.53 230.956 1320.46 231.106 1320.43 231.267C1320.41 231.425 1320.44 231.584 1320.52 231.746L1319.23 232.424C1319.08 232.147 1319.01 231.868 1319.01 231.587C1319.02 231.302 1319.08 231.028 1319.21 230.766C1319.34 230.5 1319.52 230.255 1319.75 230.031C1319.98 229.807 1320.25 229.615 1320.55 229.456C1320.91 229.27 1321.25 229.141 1321.58 229.069C1321.9 228.995 1322.2 228.979 1322.49 229.021C1322.77 229.064 1323.02 229.167 1323.25 229.332C1323.48 229.496 1323.67 229.725 1323.82 230.02C1323.93 230.236 1323.99 230.465 1323.99 230.706C1324 230.948 1323.94 231.189 1323.84 231.428C1323.73 231.667 1323.57 231.895 1323.36 232.112C1323.15 232.326 1322.89 232.514 1322.58 232.675ZM1321.41 232.812L1322.39 232.299C1322.73 232.119 1323.05 231.996 1323.36 231.929C1323.66 231.86 1323.94 231.847 1324.2 231.888C1324.46 231.928 1324.69 232.026 1324.89 232.181C1325.1 232.331 1325.27 232.537 1325.41 232.8C1325.56 233.094 1325.64 233.386 1325.64 233.678C1325.64 233.967 1325.57 234.249 1325.43 234.522C1325.3 234.794 1325.11 235.048 1324.85 235.285C1324.6 235.52 1324.3 235.73 1323.94 235.916C1323.66 236.065 1323.36 236.177 1323.04 236.255C1322.73 236.329 1322.42 236.353 1322.11 236.325C1321.81 236.298 1321.53 236.204 1321.27 236.045C1321.01 235.885 1320.8 235.644 1320.63 235.321L1321.93 234.638C1322.01 234.791 1322.13 234.908 1322.29 234.988C1322.44 235.065 1322.62 235.099 1322.81 235.091C1323.01 235.08 1323.21 235.021 1323.42 234.913C1323.66 234.788 1323.84 234.644 1323.97 234.481C1324.1 234.317 1324.17 234.147 1324.19 233.972C1324.21 233.793 1324.18 233.624 1324.1 233.465C1324.01 233.295 1323.91 233.163 1323.8 233.069C1323.69 232.975 1323.57 232.914 1323.44 232.886C1323.31 232.855 1323.17 232.857 1323.02 232.892C1322.88 232.925 1322.71 232.987 1322.54 233.078L1321.76 233.486L1321.41 232.812ZM1331.75 230.424L1332.28 231.436L1327.75 233.816L1327.22 232.804L1331.75 230.424ZM1327.6 232.602L1328.94 235.157L1327.72 235.797L1326.31 233.278L1327.6 232.602ZM1332.69 229.935L1333.92 232.553L1332.73 233.177L1331.39 230.617L1332.69 229.935ZM1328.27 225.515L1328.8 226.531L1325.77 228.121L1325.24 227.105L1328.27 225.515ZM1329.19 225.029L1332.5 231.325L1331.2 232.003L1327.9 225.708L1329.19 225.029ZM1325.08 227.189L1326.37 226.508L1327.55 229.161C1327.75 229.598 1327.9 229.997 1328 230.358C1328.11 230.714 1328.18 231.039 1328.21 231.332C1328.25 231.624 1328.27 231.891 1328.25 232.133C1328.24 232.372 1328.21 232.591 1328.16 232.79C1328.11 232.986 1328.05 233.168 1327.98 233.337C1327.91 233.503 1327.83 233.66 1327.76 233.809L1327.02 234.199L1326.49 233.187L1326.78 233.035C1326.82 232.922 1326.86 232.781 1326.89 232.611C1326.92 232.44 1326.93 232.231 1326.9 231.982C1326.88 231.729 1326.82 231.428 1326.71 231.077C1326.61 230.725 1326.46 230.313 1326.25 229.841L1325.08 227.189ZM1333.78 223.997L1334.8 230.114L1333.43 230.838L1332.46 223.315L1333.34 222.854L1333.78 223.997ZM1337.94 228.47L1333.49 224.151L1332.78 223.147L1333.67 222.682L1339.32 227.744L1337.94 228.47ZM1336.63 226.167L1337.17 227.183L1333.84 228.927L1333.31 227.911L1336.63 226.167Z" fill="#009FE3"/>
</a>
<a xlink:href="<? echo JURI::root(); ?>obiekti/fili">
<path d="M1305.6 246.538L1326.91 235.355L1327.14 235.788L1305.82 246.97L1305.6 246.538ZM1334.02 231.628L1339.8 228.597L1340.03 229.03L1334.25 232.061L1334.02 231.628Z" fill="#009FE3"/>
<rect fill="black" fill-opacity="0" y="0.140625" width="38.623" height="11.7188"/>
<path d="M1393.82 138H1344.2C1342.43 138 1341 139.433 1341 141.2V152.4C1341 154.167 1342.43 155.6 1344.2 155.6H1393.82C1395.59 155.6 1397.02 154.167 1397.02 152.4V141.2C1397.02 139.433 1395.59 138 1393.82 138Z" fill="white"/>
<path d="M1363.31 143.572L1364.9 143.57C1365.32 143.569 1365.71 143.638 1366.07 143.778C1366.43 143.914 1366.74 144.112 1367 144.372C1367.27 144.629 1367.48 144.939 1367.62 145.304C1367.77 145.665 1367.84 146.068 1367.85 146.514C1367.85 146.95 1367.77 147.348 1367.63 147.706C1367.48 148.061 1367.28 148.366 1367.01 148.62C1366.75 148.874 1366.44 149.07 1366.08 149.207C1365.72 149.345 1365.33 149.414 1364.91 149.414L1363.32 149.417C1362.9 149.417 1362.5 149.35 1362.15 149.213C1361.79 149.077 1361.48 148.884 1361.21 148.634C1360.94 148.38 1360.73 148.076 1360.58 147.722C1360.43 147.367 1360.36 146.972 1360.36 146.536C1360.36 146.09 1360.43 145.686 1360.58 145.324C1360.73 144.959 1360.93 144.647 1361.2 144.386C1361.47 144.125 1361.78 143.924 1362.14 143.784C1362.5 143.643 1362.89 143.573 1363.31 143.572ZM1363.32 144.744C1363 144.744 1362.73 144.813 1362.49 144.95C1362.25 145.087 1362.07 145.289 1361.94 145.557C1361.81 145.82 1361.75 146.146 1361.75 146.533C1361.75 146.813 1361.79 147.061 1361.86 147.275C1361.94 147.487 1362.05 147.664 1362.19 147.807C1362.33 147.95 1362.49 148.059 1362.69 148.134C1362.88 148.208 1363.09 148.245 1363.32 148.245L1364.91 148.242C1365.22 148.242 1365.49 148.175 1365.72 148.041C1365.96 147.907 1366.14 147.711 1366.27 147.454C1366.4 147.197 1366.46 146.884 1366.46 146.516C1366.46 146.227 1366.43 145.971 1366.35 145.75C1366.27 145.529 1366.17 145.343 1366.03 145.194C1365.89 145.044 1365.73 144.932 1365.54 144.858C1365.35 144.78 1365.14 144.741 1364.91 144.741L1363.32 144.744ZM1364.81 142.637L1364.82 150.332L1363.41 150.335L1363.4 142.639L1364.81 142.637ZM1370.22 147.726L1373.07 142.917L1374.53 142.915L1374.55 150.024L1373.08 150.026L1373.07 145.222L1370.22 150.031L1368.76 150.033L1368.75 142.924L1370.21 142.922L1370.22 147.726ZM1380.63 142.905L1380.63 144.053L1377.1 144.058L1377.1 142.911L1380.63 142.905ZM1381.68 142.904L1381.69 150.013L1380.22 150.015L1380.21 142.906L1381.68 142.904ZM1376.91 142.911L1378.37 142.909L1378.2 146.478C1378.17 147.012 1378.12 147.476 1378.05 147.87C1377.98 148.264 1377.88 148.6 1377.76 148.877C1377.63 149.15 1377.48 149.372 1377.3 149.541C1377.12 149.708 1376.91 149.83 1376.66 149.909C1376.42 149.984 1376.14 150.022 1375.83 150.022L1375.47 150.023L1375.47 148.88L1375.65 148.865C1375.81 148.849 1375.95 148.806 1376.07 148.738C1376.19 148.669 1376.29 148.566 1376.38 148.43C1376.47 148.293 1376.54 148.118 1376.59 147.907C1376.65 147.692 1376.7 147.43 1376.73 147.12C1376.76 146.811 1376.79 146.45 1376.8 146.036L1376.91 142.911ZM1384.37 147.704L1387.22 142.895L1388.68 142.893L1388.7 150.002L1387.23 150.004L1387.22 145.2L1384.37 150.009L1382.91 150.011L1382.9 142.902L1384.36 142.9L1384.37 147.704Z" fill="#009FE3"/>
</a>
<a xlink:href="<? echo JURI::root(); ?>obiekti/bassein">
<path d="M1360.02 151.023L1389.33 150.978L1389.33 151.466L1360.02 151.512L1360.02 151.023Z" fill="#009FE3"/>
<rect fill="black" fill-opacity="0" y="0.140625" width="29.3115" height="11.7188"/>
<path d="M1350.93 142L1352.51 145.16L1356.06 145.667L1353.49 148.126L1354.1 151.6L1350.93 149.96L1347.76 151.6L1348.36 148.126L1345.8 145.667L1349.34 145.16L1350.93 142Z" fill="#009FE3"/>
<path d="M1418.44 251.491L1360.92 280.8C1359.31 281.622 1358.65 283.566 1359.45 285.14L1364.54 295.12C1365.34 296.694 1367.3 297.304 1368.91 296.482L1426.43 267.173C1428.05 266.35 1428.71 264.407 1427.9 262.832L1422.82 252.853C1422.02 251.278 1420.06 250.669 1418.44 251.491Z" fill="white"/>
<path d="M1368.91 280.805L1371.75 282.902L1375.14 281.745L1373.97 285.1L1376.09 287.92L1372.52 287.898L1370.44 290.798L1369.4 287.428L1366 286.401L1368.93 284.341L1368.91 280.805Z" fill="#009FE3"/>
<path d="M1382.55 275.539L1383.09 276.55L1380.27 278.064L1383.1 283.316L1381.81 284.007L1378.45 277.744L1382.55 275.539ZM1380.52 279.575L1381.98 278.789C1382.47 278.524 1382.94 278.378 1383.38 278.35C1383.83 278.323 1384.22 278.405 1384.57 278.597C1384.93 278.789 1385.21 279.082 1385.42 279.474C1385.58 279.773 1385.67 280.074 1385.69 280.379C1385.72 280.682 1385.67 280.979 1385.56 281.273C1385.45 281.561 1385.27 281.833 1385.03 282.088C1384.79 282.342 1384.49 282.569 1384.12 282.768L1381.81 284.007L1378.45 277.744L1379.74 277.049L1382.56 282.305L1383.58 281.761C1383.82 281.629 1384 281.474 1384.11 281.295C1384.22 281.117 1384.28 280.931 1384.28 280.736C1384.28 280.536 1384.23 280.343 1384.13 280.157C1384.03 279.979 1383.9 279.841 1383.74 279.742C1383.58 279.639 1383.4 279.589 1383.2 279.592C1382.99 279.595 1382.77 279.663 1382.52 279.796L1381.06 280.582L1380.52 279.575ZM1387.1 274.474L1388.19 280.581L1386.81 281.318L1385.77 273.806L1386.65 273.336L1387.1 274.474ZM1391.3 278.905L1386.81 274.632L1386.09 273.635L1386.97 273.161L1392.68 278.166L1391.3 278.905ZM1389.97 276.616L1390.52 277.626L1387.21 279.404L1386.67 278.393L1389.97 276.616ZM1395.7 273.867L1396.98 273.176C1397.18 273.611 1397.27 274.048 1397.24 274.486C1397.21 274.922 1397.06 275.33 1396.79 275.711C1396.53 276.09 1396.14 276.418 1395.62 276.694C1395.22 276.909 1394.83 277.034 1394.43 277.067C1394.04 277.098 1393.66 277.044 1393.29 276.904C1392.93 276.764 1392.59 276.54 1392.27 276.233C1391.96 275.927 1391.68 275.544 1391.43 275.085L1391.2 274.651C1390.95 274.192 1390.79 273.745 1390.71 273.311C1390.63 272.872 1390.64 272.461 1390.72 272.078C1390.81 271.694 1390.98 271.346 1391.22 271.034C1391.46 270.723 1391.78 270.462 1392.17 270.25C1392.7 269.97 1393.19 269.828 1393.65 269.825C1394.11 269.82 1394.53 269.93 1394.91 270.157C1395.29 270.381 1395.61 270.695 1395.88 271.098L1394.59 271.791C1394.44 271.547 1394.27 271.36 1394.09 271.231C1393.91 271.1 1393.71 271.037 1393.49 271.042C1393.26 271.043 1393.01 271.12 1392.72 271.274C1392.51 271.39 1392.34 271.531 1392.22 271.697C1392.11 271.864 1392.04 272.058 1392.02 272.28C1392 272.502 1392.02 272.753 1392.1 273.031C1392.19 273.306 1392.32 273.609 1392.49 273.942L1392.73 274.385C1392.91 274.709 1393.08 274.981 1393.27 275.201C1393.44 275.419 1393.63 275.585 1393.82 275.7C1394.01 275.811 1394.21 275.867 1394.42 275.866C1394.63 275.862 1394.85 275.798 1395.08 275.674C1395.35 275.529 1395.55 275.367 1395.67 275.187C1395.8 275.007 1395.87 274.808 1395.87 274.589C1395.87 274.369 1395.82 274.128 1395.7 273.867ZM1401.46 270.769L1402.75 270.078C1402.95 270.514 1403.03 270.95 1403 271.388C1402.97 271.824 1402.82 272.233 1402.56 272.614C1402.29 272.993 1401.9 273.32 1401.39 273.596C1400.99 273.812 1400.59 273.937 1400.2 273.97C1399.8 274.001 1399.42 273.946 1399.06 273.807C1398.69 273.666 1398.35 273.443 1398.04 273.136C1397.72 272.829 1397.44 272.446 1397.19 271.988L1396.96 271.553C1396.71 271.094 1396.55 270.648 1396.47 270.213C1396.39 269.774 1396.4 269.363 1396.49 268.981C1396.57 268.596 1396.74 268.249 1396.98 267.937C1397.23 267.625 1397.54 267.364 1397.94 267.153C1398.46 266.873 1398.95 266.731 1399.41 266.727C1399.87 266.722 1400.29 266.833 1400.67 267.059C1401.05 267.284 1401.37 267.598 1401.64 268.001L1400.35 268.694C1400.2 268.449 1400.04 268.263 1399.86 268.134C1399.67 268.003 1399.47 267.939 1399.25 267.944C1399.03 267.945 1398.77 268.023 1398.49 268.177C1398.27 268.292 1398.11 268.433 1397.99 268.6C1397.87 268.766 1397.8 268.961 1397.78 269.183C1397.76 269.405 1397.79 269.655 1397.87 269.934C1397.95 270.208 1398.08 270.512 1398.26 270.844L1398.5 271.287C1398.67 271.611 1398.85 271.883 1399.03 272.104C1399.21 272.321 1399.39 272.488 1399.59 272.603C1399.78 272.714 1399.98 272.769 1400.18 272.769C1400.39 272.764 1400.61 272.7 1400.84 272.577C1401.11 272.432 1401.31 272.27 1401.44 272.09C1401.57 271.91 1401.63 271.71 1401.63 271.492C1401.64 271.272 1401.58 271.031 1401.46 270.769ZM1408.37 268.436L1408.91 269.442L1405.58 271.233L1405.04 270.227L1408.37 268.436ZM1402.63 264.745L1406 271.007L1404.71 271.7L1401.34 265.438L1402.63 264.745ZM1406.48 265.964L1407.01 266.944L1404.11 268.502L1403.58 267.522L1406.48 265.964ZM1405.54 263.182L1406.09 264.193L1402.76 265.982L1402.21 264.971L1405.54 263.182ZM1409.82 266.339L1410.06 260.755L1411.35 260.061L1414.71 266.324L1413.42 267.017L1411.15 262.785L1410.91 268.369L1409.62 269.063L1406.25 262.801L1407.54 262.107L1409.82 266.339ZM1408.54 259.452L1409.42 258.978C1409.56 259.224 1409.61 259.477 1409.59 259.735C1409.57 259.989 1409.48 260.231 1409.32 260.46C1409.15 260.686 1408.92 260.881 1408.61 261.044C1408.15 261.293 1407.72 261.371 1407.33 261.281C1406.93 261.189 1406.64 260.957 1406.44 260.584L1407.31 260.113C1407.39 260.262 1407.51 260.371 1407.67 260.439C1407.82 260.506 1408.02 260.478 1408.24 260.356C1408.47 260.236 1408.59 260.093 1408.62 259.926C1408.65 259.759 1408.62 259.601 1408.54 259.452ZM1418.01 259.766L1418.55 260.773L1415.29 262.53L1414.74 261.523L1418.01 259.766ZM1413.76 258.767L1417.12 265.029L1415.83 265.723L1412.47 259.46L1413.76 258.767ZM1417.56 256.721L1420.93 262.984L1419.64 263.675L1416.28 257.412L1417.56 256.721Z" fill="#009FE3"/>
</a>
<path d="M1381.72 285.163L1421.95 263.541L1422.19 263.971L1381.95 285.593L1381.72 285.163Z" fill="#009FE3"/>
<rect fill="black" fill-opacity="0" y="0.140625" width="45.6738" height="11.7188"/>
<path d="M1340 282L1321 245" stroke="white"/>
<path d="M1369 155V199" stroke="white"/>
<path d="M1363 251L1375 274" stroke="white"/>
<path d="M675 596L655 556" stroke="white"/>
<path d="M490.764 632.056L526.973 702.202C528.614 705.383 532.806 706.484 536.335 704.663L642.058 650.089C645.587 648.268 647.117 644.213 645.476 641.032L609.267 570.886C607.625 567.705 603.433 566.604 599.904 568.426L494.181 622.999C490.652 624.821 489.122 628.875 490.764 632.056Z" stroke="#333333" stroke-width="0.899306" stroke-dasharray="1.8 1.8"/>
<path d="M584.673 620.381L583.146 617.638L580.74 618.977L582.267 621.72L580.983 622.435L577.565 616.297L578.849 615.582L580.149 617.916L582.555 616.576L581.256 614.242L582.54 613.527L585.957 619.666L584.673 620.381Z" fill="#333333"/>
<path d="M575.966 625.111C575.504 625.153 575.064 625.103 574.667 624.948C574.258 624.796 573.887 624.555 573.546 624.232C573.202 623.906 572.898 623.517 572.644 623.06C572.388 622.601 572.217 622.138 572.122 621.676C572.027 621.214 572.019 620.774 572.107 620.35C572.183 619.928 572.371 619.527 572.65 619.156C572.929 618.785 573.312 618.464 573.806 618.189C574.263 617.935 574.718 617.789 575.171 617.752C575.624 617.716 576.063 617.767 576.472 617.92C576.888 618.063 577.277 618.291 577.629 618.61C577.99 618.923 578.294 619.312 578.55 619.772C578.804 620.228 578.975 620.691 579.052 621.166C579.137 621.632 579.128 622.085 579.032 622.517C578.945 622.942 578.756 623.342 578.487 623.708C578.216 624.073 577.853 624.383 577.397 624.637C576.902 624.913 576.428 625.068 575.966 625.111ZM573.928 622.345C574.098 622.651 574.293 622.912 574.512 623.125C574.732 623.342 574.971 623.503 575.219 623.612C575.465 623.719 575.718 623.77 575.986 623.76C576.254 623.749 576.512 623.675 576.778 623.527C577.035 623.384 577.243 623.198 577.394 622.976C577.535 622.759 577.634 622.512 577.663 622.251C577.71 621.977 577.691 621.697 577.624 621.397C577.556 621.096 577.437 620.793 577.266 620.487C577.095 620.18 576.901 619.92 576.682 619.706C576.462 619.49 576.233 619.325 575.977 619.223C575.739 619.108 575.476 619.061 575.217 619.067C574.949 619.078 574.682 619.157 574.425 619.3C574.159 619.448 573.96 619.629 573.81 619.851C573.659 620.073 573.57 620.315 573.533 620.584C573.494 620.85 573.504 621.137 573.572 621.438C573.638 621.736 573.757 622.039 573.928 622.345Z" fill="#333333"/>
<path d="M572.404 627.216L570.091 623.061L570.072 623.071L569.96 628.577L568.657 629.302L565.239 623.164L566.466 622.481L568.793 626.661L568.812 626.65L568.91 621.12L570.213 620.395L573.631 626.533L572.404 627.216Z" fill="#333333"/>
<path d="M567.097 630.168L563.226 632.323L563.959 633.64L562.846 634.259L561.523 631.883L562.055 631.586C562.026 631.377 561.994 631.163 561.95 630.949C561.916 630.732 561.864 630.504 561.803 630.26C561.742 630.017 561.66 629.758 561.567 629.478C561.473 629.199 561.353 628.892 561.214 628.553C561.073 628.212 560.903 627.839 560.704 627.437C560.512 627.025 560.274 626.575 560.008 626.074L564.193 623.744L567.02 628.822L567.609 628.493L568.933 630.87L567.829 631.484L567.097 630.168ZM563.161 629.947C563.234 630.257 563.293 630.565 563.339 630.871L565.736 629.537L563.496 625.515L561.727 626.499C561.78 626.617 561.859 626.759 561.946 626.936C562.042 627.109 562.14 627.308 562.25 627.528C562.349 627.75 562.458 627.99 562.567 628.254C562.675 628.515 562.787 628.784 562.885 629.072C562.982 629.358 563.08 629.646 563.161 629.947Z" fill="#333333"/>
<path d="M562.084 632.955L560.695 633.728L559.591 632.685L557.328 633.946L557.604 635.449L556.254 636.201L555.033 628.839L556.498 628.024L562.084 632.955ZM558.649 631.821L556.525 629.819L556.516 629.824L557.08 632.695L558.649 631.821Z" fill="#333333"/>
<path d="M547.786 632.883L552.817 630.082L553.405 631.137L551.531 632.18L554.361 637.263L553.077 637.978L550.248 632.895L548.374 633.939L547.786 632.883Z" fill="#333333"/>
<path d="M547.099 639.856C547.344 639.848 547.58 639.78 547.808 639.653C548.084 639.499 548.28 639.336 548.404 639.157C548.519 638.983 548.605 638.802 548.634 638.629C548.672 638.452 548.678 638.284 548.653 638.126C548.637 637.964 548.612 637.829 548.586 637.715L549.851 637.011C549.998 637.432 550.07 637.83 550.066 638.204C550.061 638.575 549.992 638.921 549.868 639.234C549.743 639.548 549.554 639.835 549.32 640.086C549.086 640.337 548.807 640.552 548.474 640.737C548.018 640.992 547.576 641.139 547.141 641.185C546.704 641.227 546.288 641.174 545.884 641.031C545.49 640.882 545.12 640.644 544.777 640.318C544.422 639.994 544.118 639.581 543.845 639.091C543.634 638.713 543.482 638.349 543.378 638.006C543.283 637.657 543.227 637.332 543.228 637.021C543.228 636.709 543.266 636.417 543.341 636.149C543.424 635.873 543.534 635.624 543.672 635.401C543.818 635.171 543.99 634.965 544.189 634.786C544.386 634.603 544.608 634.443 544.837 634.316C545.169 634.13 545.484 634.001 545.789 633.922C546.084 633.849 546.364 633.815 546.62 633.826C546.884 633.832 547.12 633.875 547.347 633.946C547.564 634.023 547.764 634.114 547.94 634.228C548.114 634.34 548.27 634.462 548.407 634.598C548.534 634.735 548.644 634.866 548.727 634.994L547.453 635.703C547.402 635.656 547.346 635.6 547.275 635.541C547.203 635.478 547.131 635.416 547.04 635.365C546.959 635.308 546.859 635.263 546.751 635.225C546.642 635.187 546.529 635.162 546.401 635.156C546.264 635.157 546.124 635.173 545.97 635.211C545.807 635.254 545.636 635.326 545.455 635.426C545.379 635.469 545.289 635.531 545.196 635.61C545.102 635.687 545.018 635.783 544.935 635.902C544.85 636.019 544.787 636.152 544.727 636.313C544.677 636.469 544.653 636.649 544.646 636.861C544.657 637.059 544.696 637.286 544.763 637.541C544.83 637.795 544.958 638.07 545.129 638.376C545.313 638.707 545.507 638.988 545.729 639.207C545.941 639.432 546.159 639.601 546.393 639.707C546.627 639.815 546.866 639.863 547.099 639.856Z" fill="#333333"/>
<path d="M595.26 622.336L597.769 620.978C598.135 620.78 598.475 620.677 598.788 620.671C599.105 620.654 599.393 620.703 599.653 620.82C599.915 620.937 600.148 621.106 600.354 621.329C600.557 621.546 600.731 621.786 600.874 622.052C601.075 622.423 601.193 622.775 601.227 623.109C601.266 623.432 601.231 623.734 601.126 624.013C601.026 624.291 600.862 624.548 600.629 624.785C600.397 625.022 600.111 625.233 599.773 625.416L599.007 625.831L600.544 628.668L599.109 629.445L595.26 622.336ZM599.072 624.431C599.359 624.276 599.54 624.066 599.619 623.8C599.706 623.53 599.649 623.213 599.451 622.847C599.258 622.489 599.034 622.258 598.781 622.156C598.527 622.052 598.222 622.098 597.863 622.292L597.266 622.616L598.436 624.775L599.072 624.431Z" fill="#333333"/>
<path d="M595.908 631.316C595.37 631.606 594.896 631.752 594.484 631.752C594.068 631.745 593.687 631.629 593.343 631.404C593.001 631.169 592.683 630.843 592.389 630.427C592.098 630.001 591.803 629.512 591.505 628.962C591.214 628.424 590.969 627.916 590.772 627.44C590.577 626.954 590.474 626.503 590.464 626.088C590.46 625.669 590.569 625.284 590.791 624.932C591.009 624.574 591.387 624.249 591.924 623.959C592.462 623.667 592.94 623.529 593.359 623.542C593.775 623.548 594.154 623.67 594.496 623.904C594.844 624.137 595.166 624.469 595.461 624.902C595.758 625.324 596.052 625.804 596.344 626.342C596.642 626.893 596.886 627.408 597.078 627.887C597.272 628.357 597.371 628.802 597.375 629.221C597.381 629.629 597.274 630.009 597.052 630.361C596.827 630.706 596.446 631.024 595.908 631.316ZM595.353 630.29C595.565 630.175 595.71 630.037 595.785 629.875C595.864 629.704 595.881 629.498 595.836 629.255C595.793 629.004 595.693 628.707 595.533 628.364C595.377 628.011 595.169 627.596 594.91 627.118C594.651 626.64 594.418 626.242 594.212 625.925C594.013 625.604 593.819 625.357 593.631 625.185C593.45 625.007 593.267 624.909 593.084 624.888C592.904 624.857 592.709 624.899 592.496 625.014C592.284 625.128 592.138 625.272 592.059 625.444C591.984 625.604 591.967 625.811 592.008 626.062C592.057 626.311 592.158 626.609 592.311 626.955C592.471 627.298 592.68 627.707 592.938 628.186C593.198 628.663 593.428 629.066 593.632 629.393C593.838 629.711 594.032 629.958 594.213 630.134C594.398 630.3 594.579 630.399 594.76 630.431C594.943 630.452 595.14 630.405 595.353 630.29Z" fill="#333333"/>
<path d="M586.853 628.405L585.3 629.247L584.664 628.071L589.203 625.614L589.839 626.788L588.287 627.629L591.499 633.563L590.065 634.339L586.853 628.405Z" fill="#333333"/>
<path d="M579.695 630.767L581.129 629.991L582.671 632.838L582.69 632.827L582.961 629L584.513 628.159L584.232 632.251L588.581 635.148L586.969 636.021L583.925 633.897L583.835 634.989L584.977 637.099L583.544 637.875L579.695 630.767Z" fill="#333333"/>
<path d="M579.221 640.262C579.16 640.294 579.111 640.321 579.072 640.343C579.031 640.364 578.987 640.384 578.937 640.403C578.897 640.425 578.845 640.448 578.782 640.474C578.729 640.502 578.652 640.536 578.552 640.572L577.965 639.487C578.114 639.431 578.26 639.366 578.399 639.291C578.631 639.165 578.768 639.014 578.81 638.837C578.851 638.66 578.859 638.436 578.833 638.168L578.816 637.971L574.046 633.82L575.639 632.958L578.576 635.886L577.69 631.847L579.183 631.039L580.252 637.077C580.334 637.514 580.384 637.893 580.405 638.218C580.428 638.531 580.41 638.811 580.346 639.06C580.28 639.302 580.157 639.518 579.978 639.71C579.799 639.902 579.545 640.086 579.221 640.262Z" fill="#333333"/>
<path d="M569.362 636.359L571.871 635.001C572.235 634.804 572.575 634.701 572.888 634.694C573.205 634.678 573.494 634.727 573.755 634.843C574.015 634.96 574.249 635.13 574.456 635.353C574.659 635.569 574.831 635.809 574.975 636.075C575.177 636.447 575.294 636.8 575.329 637.133C575.366 637.456 575.333 637.757 575.227 638.038C575.128 638.314 574.962 638.571 574.73 638.808C574.498 639.046 574.213 639.256 573.875 639.44L573.108 639.855L574.644 642.692L573.211 643.468L569.362 636.359ZM573.174 638.454C573.459 638.3 573.641 638.089 573.72 637.823C573.806 637.554 573.75 637.236 573.553 636.872C573.358 636.513 573.135 636.282 572.881 636.179C572.628 636.075 572.322 636.121 571.963 636.316L571.366 636.639L572.536 638.799L573.174 638.454Z" fill="#333333"/>
<path d="M566.39 639.485L564.836 640.325L564.2 639.151L568.739 636.692L569.375 637.867L567.823 638.707L571.036 644.641L569.602 645.417L566.39 639.485Z" fill="#333333"/>
<path d="M565.506 647.771C564.969 648.062 564.494 648.207 564.083 648.207C563.667 648.2 563.286 648.085 562.941 647.86C562.599 647.624 562.282 647.299 561.988 646.883C561.696 646.456 561.402 645.969 561.104 645.417C560.812 644.88 560.568 644.372 560.37 643.896C560.175 643.41 560.073 642.959 560.063 642.543C560.059 642.125 560.168 641.74 560.39 641.388C560.608 641.03 560.985 640.705 561.523 640.414C562.034 640.138 562.481 640.003 562.862 640.011C563.251 640.015 563.588 640.106 563.875 640.287C564.157 640.46 564.396 640.687 564.59 640.967C564.788 641.238 564.958 641.502 565.097 641.761L563.664 642.538C563.384 642.019 563.118 641.678 562.866 641.515C562.618 641.34 562.33 641.342 562.005 641.518C561.826 641.614 561.703 641.746 561.638 641.91C561.575 642.064 561.57 642.268 561.623 642.523C561.67 642.772 561.777 643.079 561.941 643.444C562.102 643.805 562.318 644.236 562.591 644.74C562.883 645.278 563.134 645.704 563.347 646.018C563.566 646.328 563.763 646.556 563.937 646.703C564.114 646.838 564.276 646.909 564.425 646.915C564.577 646.91 564.729 646.865 564.882 646.784C565.007 646.715 565.114 646.632 565.198 646.535C565.285 646.427 565.335 646.289 565.347 646.119C565.354 645.944 565.319 645.727 565.239 645.469C565.156 645.205 565.011 644.881 564.802 644.496L566.236 643.72C566.447 644.111 566.617 644.496 566.744 644.873C566.868 645.245 566.917 645.605 566.891 645.953C566.868 646.291 566.748 646.617 566.533 646.932C566.32 647.237 565.978 647.516 565.506 647.771Z" fill="#333333"/>
<path d="M553.797 644.798L555.231 644.022L556.702 646.74L558.374 645.835L556.903 643.117L558.336 642.34L562.186 649.448L560.751 650.224L559.043 647.068L557.371 647.975L559.08 651.131L557.645 651.907L553.797 644.798Z" fill="#333333"/>
<path d="M554.444 653.768C553.906 654.059 553.432 654.204 553.02 654.205C552.604 654.197 552.223 654.082 551.879 653.857C551.536 653.622 551.219 653.296 550.926 652.88C550.634 652.454 550.339 651.966 550.041 651.415C549.75 650.877 549.505 650.37 549.308 649.893C549.113 649.407 549.01 648.956 549.001 648.541C548.996 648.122 549.106 647.737 549.327 647.385C549.545 647.027 549.923 646.702 550.461 646.411C550.998 646.12 551.476 645.982 551.895 645.995C552.311 646.001 552.69 646.123 553.033 646.357C553.38 646.59 553.702 646.922 553.997 647.355C554.294 647.777 554.588 648.257 554.88 648.795C555.178 649.346 555.422 649.861 555.614 650.341C555.809 650.811 555.908 651.255 555.911 651.674C555.917 652.082 555.81 652.462 555.589 652.814C555.364 653.159 554.982 653.477 554.444 653.768ZM553.889 652.743C554.101 652.627 554.245 652.49 554.321 652.328C554.4 652.157 554.417 651.951 554.372 651.709C554.33 651.456 554.229 651.16 554.069 650.817C553.913 650.465 553.705 650.049 553.446 649.571C553.187 649.093 552.954 648.695 552.749 648.378C552.549 648.057 552.356 647.81 552.167 647.637C551.986 647.461 551.804 647.362 551.62 647.341C551.441 647.31 551.244 647.352 551.033 647.467C550.82 647.581 550.674 647.725 550.595 647.896C550.52 648.057 550.503 648.264 550.544 648.515C550.593 648.764 550.694 649.062 550.847 649.408C551.007 649.751 551.216 650.161 551.475 650.639C551.734 651.116 551.965 651.519 552.167 651.846C552.374 652.163 552.568 652.411 552.749 652.587C552.934 652.754 553.116 652.852 553.295 652.884C553.478 652.905 553.676 652.858 553.889 652.743Z" fill="#333333"/>
<path d="M543.112 650.572L544.546 649.796L546.087 652.643L546.107 652.632L546.378 648.804L547.93 647.963L547.649 652.055L551.998 654.953L550.386 655.826L547.342 653.701L547.252 654.794L548.394 656.904L546.961 657.68L543.112 650.572Z" fill="#333333"/>
<path d="M1661 749H-61V877H1661V749Z" fill="url(#paint2_linear_544_2)"/>
<path d="M1714 80H-8V17H1714V80Z" fill="url(#paint3_linear_544_2)"/>
</g>
<path d="M1128.62 442.774C1128.69 443.034 1128.72 443.307 1128.7 443.595C1128.68 443.884 1128.6 444.167 1128.48 444.445C1128.36 444.719 1128.18 444.976 1127.95 445.217C1127.73 445.457 1127.44 445.656 1127.1 445.813C1126.73 445.983 1126.36 446.08 1125.98 446.106C1125.62 446.124 1125.26 446.064 1124.92 445.928C1124.58 445.784 1124.26 445.556 1123.96 445.247C1123.66 444.933 1123.39 444.528 1123.16 444.026C1123.01 443.69 1122.9 443.371 1122.85 443.065C1122.8 442.755 1122.79 442.465 1122.82 442.195C1122.85 441.921 1122.9 441.67 1123 441.438C1123.1 441.204 1123.2 440.998 1123.34 440.814C1123.48 440.626 1123.64 440.462 1123.81 440.326C1123.98 440.185 1124.15 440.075 1124.33 439.994C1124.7 439.821 1125.07 439.72 1125.44 439.687C1125.8 439.658 1126.15 439.709 1126.48 439.843C1126.82 439.965 1127.12 440.178 1127.41 440.471C1127.69 440.76 1127.94 441.139 1128.16 441.609L1128.38 442.083L1124.35 443.932C1124.47 444.2 1124.62 444.428 1124.79 444.614C1124.97 444.796 1125.15 444.935 1125.36 445.028C1125.56 445.121 1125.78 445.168 1126.01 445.166C1126.24 445.159 1126.48 445.101 1126.71 444.994C1126.95 444.882 1127.15 444.752 1127.28 444.606C1127.42 444.46 1127.52 444.307 1127.58 444.15C1127.65 443.99 1127.69 443.83 1127.7 443.668C1127.71 443.503 1127.71 443.347 1127.7 443.197L1128.62 442.774ZM1127.08 441.764C1126.94 441.499 1126.79 441.281 1126.62 441.106C1126.46 440.927 1126.28 440.798 1126.08 440.718C1125.88 440.635 1125.67 440.6 1125.45 440.613C1125.23 440.622 1125.01 440.68 1124.78 440.784C1124.56 440.884 1124.39 441.015 1124.24 441.186C1124.1 441.353 1123.99 441.542 1123.93 441.756C1123.85 441.968 1123.82 442.195 1123.83 442.44C1123.85 442.677 1123.9 442.923 1124 443.175L1127.08 441.764ZM1122.2 438.763L1123.15 438.324L1123.65 439.401L1122.69 439.839L1122.2 438.763ZM1123.89 437.986L1124.84 437.551L1125.33 438.628L1124.39 439.063L1123.89 437.986Z" fill="white"/>
</g>
<defs>
<filter id="filter0_d_544_2" x="1348.28" y="167.984" width="41.3685" height="71.0443" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
<feFlood flood-opacity="0" result="BackgroundImageFix"/>
<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
<feOffset dy="1.79861"/>
<feGaussianBlur stdDeviation="5.39583"/>
<feComposite in2="hardAlpha" operator="out"/>
<feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.05 0"/>
<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_544_2"/>
<feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_544_2" result="shape"/>
</filter>
<filter id="filter1_d_544_2" x="1314.93" y="260.788" width="50.8167" height="51.0364" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
<feFlood flood-opacity="0" result="BackgroundImageFix"/>
<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
<feOffset dy="1.79861"/>
<feGaussianBlur stdDeviation="5.39583"/>
<feComposite in2="hardAlpha" operator="out"/>
<feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.05 0"/>
<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_544_2"/>
<feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_544_2" result="shape"/>
</filter>
<filter id="filter2_d_544_2" x="646.552" y="567.351" width="64.4964" height="76.513" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
<feFlood flood-opacity="0" result="BackgroundImageFix"/>
<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
<feOffset dy="1.79861"/>
<feGaussianBlur stdDeviation="5.39583"/>
<feComposite in2="hardAlpha" operator="out"/>
<feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.05 0"/>
<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_544_2"/>
<feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_544_2" result="shape"/>
</filter>
<filter id="filter3_d_544_2" x="1332.45" y="225.249" width="60.0618" height="55.7474" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
<feFlood flood-opacity="0" result="BackgroundImageFix"/>
<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
<feOffset dy="1.79861"/>
<feGaussianBlur stdDeviation="5.39583"/>
<feComposite in2="hardAlpha" operator="out"/>
<feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.05 0"/>
<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_544_2"/>
<feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_544_2" result="shape"/>
</filter>
<linearGradient id="paint0_linear_544_2" x1="980" y1="6" x2="980" y2="48" gradientUnits="userSpaceOnUse">
<stop/>
<stop offset="1" stop-opacity="0.3"/>
</linearGradient>
<linearGradient id="paint1_linear_544_2" x1="180" y1="417" x2="360" y2="417" gradientUnits="userSpaceOnUse">
<stop/>
<stop offset="1" stop-opacity="0.1"/>
</linearGradient>
<linearGradient id="paint2_linear_544_2" x1="822.601" y1="877" x2="826.719" y2="749.115" gradientUnits="userSpaceOnUse">
<stop/>
<stop offset="1" stop-opacity="0.3"/>
</linearGradient>
<linearGradient id="paint3_linear_544_2" x1="875.601" y1="17" x2="876.6" y2="79.9927" gradientUnits="userSpaceOnUse">
<stop/>
<stop offset="1" stop-opacity="0.3"/>
</linearGradient>
<clipPath id="clip0_544_2">
<rect width="1600" height="906" fill="white"/>
</clipPath>
</defs>
</svg>
                    </figure>

                </div>
                 <div class="container">
                 <!--    <div class="col-12 col-xl-5 order-1 order-xl-0"> -->
                         <p align="center">
                        <br>
                        <b>ООО «ДелоСпорт» 2026</b>
                        <br>
                        <a href=https://делоспорт.рф/contacts>Наши реквизиты</a>
                        <br>
                        <a href=https://делоспорт.рф/images/pdf/Vedomost_SOUT.pdf>Сводная ведомость результатов проведения СОУТ</a>
                        <br>
                        <a href=https://делоспорт.рф/images/pdf/Perechen_UP_work.pdf>Перечень рекомендуемых мероприятий по улучшению труда</a>
                        </p>

                  <!-- </div> -->
  </div>
        </footer>
        <div class="order" style="display:none;">
            <div class="order_body">
                <div class="order_header">
                    <h3>Заявка на бронирование</h3>
                    <a class="order_close"></a>
                </div>
                <div class="order_data">
                    <h5 id="order_data_header">Открытый корт с травой</h5>
                    <div id="order_data_text">«Конструктор». Москва, ул. Большая Филевская, д.32</div>
                </div>
                <div class="order_content">
                    <form class="order_form">
                        <label for="order_name">Ваше имя <span class="red">*</span></label>
                        <input id="order_name" type="text"/>
                        <label for="order_phone">Номер телефона <span class="red">*</span></label>
                        <input id="order_phone" type="text"/>
                                                <a id="order_submit">Отправить</a>

                        <div class="input">
                        <input type="checkbox" class="custom-checkbox" id="app" name="app" value="yes" >
                        <label for="app"><span>Вы соглашаетесь с <a href="https://делоспорт.рф/images/pdf/personal_confidential_2.pdf" target="_blank">политикой конфиденциальности.</a></span></label>
                        </div>
                        <div class="input">
                        <input type="checkbox" class="custom-checkbox" id="app_cookie" name="app" value="yes" >
                        <label for="app_cookie"><span>Вы даёте своё <a href="https://делоспорт.рф/pravila-upravleniya-cookie" target="_blank">согласие на обработку персональных данных.</a></span></label>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="success" style="display:none;">
            <div class="order_body">
                <div class="order_header">
                    <h3>Заявка отправлена</h3>
                    <a class="order_close"></a>
                </div>
                <div class="order_content">
                        <p>Мы получили вашу заявку. Скоро вам позвонит администратор.</p>
                        <p>Спасибо, что выбираете ДелоСпорт!</p><br/>
                        <a class="order_exit">Закрыть</a>
                </div>
            </div>
        </div>

    <script>
        jQuery("#menu_icon").click(function() {
                jQuery(this).toggleClass('burger close');
                jQuery("#menu_pane").toggleClass('vis novis');
            });
            //jQuery(".order").hide();
            jQuery(".book").click(function() {
                var order_title = jQuery(this).closest('.item').find('.title').text();
                var order_desc  = jQuery(this).closest('.item').find('.data').text();
                var order_desc  = order_desc.replace(/ +(?= )/g,'');
                jQuery("#order_data_header").text(order_title);
                jQuery("#order_data_text").text(order_desc);
                jQuery(".order").show();
            });
            jQuery('#order_name').on('keyup', function() {
                if (this.value.length>=2){
                    jQuery(this).css('border','1px solid #EEE');
                }
            });
            jQuery('#order_phone').on('keyup', function() {
                if (this.value.length>=10){
                    jQuery(this).css('border','1px solid #EEE');
                }
            });
            jQuery("#order_submit").click(function() {
                var error       = 0;
                var order_title = jQuery("#order_data_header").text();
                var order_desc  = jQuery("#order_data_text").text();
                var order_desc  = order_desc.replace(/(\r\n|\n|\r)/gm, "");
                var order_name  = jQuery("#order_name").val();
                var order_phone = jQuery("#order_phone").val();
                if (order_name.length<2){
                    jQuery("#order_name").css('border','1px solid #FF6767');
                    var error   = 1;
                }
                if (order_phone.length<10){
                    jQuery("#order_phone").css('border','1px solid #FF6767');
                    var error   = 1;
                }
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
                    die();
                }
                else {
                    jQuery.ajax({
                        type: "POST",
                        data: {
                            order_title : order_title,
                            order_desc  : order_desc,
                            order_name  : order_name,
                            order_phone : order_phone
                        },
                        url: '<? echo JURI::root(); ?>order.php',success: function () {
                            jQuery(".order").hide();
                            ym(91009578,'reachGoal','formsend');
                            jQuery(".success").show();
                        },
                            error: function (){
                                alert('К сожалению произошла ошибка :('+'\n'+'Попробуйте ещё раз или позвоните нам.');
                            }
                    });
                }
            });
            jQuery(".order_close").click(function() {
                jQuery(".order").hide();
                jQuery("#order_data_header").text('');
                jQuery("#order_data_text").text('');
            });
            jQuery(".order_exit").click(function() {
                jQuery(".success").hide();
                jQuery("#order_data_header").text('');
                jQuery("#order_data_text").text('');
            });
      jQuery('form[name="quixform"]').bind('submit', function(e) {
        ym(91009578,'reachGoal','formsend');
      });

    </script>
    <!--
  <div class="mango-callback" data-settings='{"type":"", "id": "MTAwMTg0MDM=","autoDial" : "0", "lang" : "ru-ru", "host":"widgets.mango-office.ru/", "errorMessage": "В данный момент наблюдаются технические проблемы и совершение звонка невозможно"}'>
</div>
<script>!function(t){function e(){i=document.querySelectorAll(".button-widget-open");for(var e=0;e<i.length;e++)"true"!=i[e].getAttribute("init")&&(options=JSON.parse(i[e].closest('.'+t).getAttribute("data-settings")),i[e].setAttribute("onclick","alert('"+options.errorMessage+"(0000)'); return false;"))}function o(t,e,o,n,i,r){var s=document.createElement(t);for(var a in e)s.setAttribute(a,e[a]);s.readyState?s.onreadystatechange=o:(s.onload=n,s.onerror=i),r(s)}function n(){for(var t=0;t<i.length;t++){var e=i[t];if("true"!=e.getAttribute("init")){options=JSON.parse(e.getAttribute("data-settings"));var o=new MangoWidget({host:window.location.protocol+'//'+options.host,id:options.id,elem:e,message:options.errorMessage});o.initWidget(),e.setAttribute("init","true"),i[t].setAttribute("onclick","")}}}host=window.location.protocol+"//widgets.mango-office.ru/";var i=document.getElementsByClassName(t);o("link",{rel:"stylesheet",type:"text/css",href:host+"css/widget-button.css"},function(){},function(){},e,function(t){var headTag=document.querySelector('head');headTag.insertBefore(t,headTag.firstChild)}),o("script",{type:"text/javascript",src:host+"widgets/mango-callback.js"},function(){("complete"==this.readyState||"loaded"==this.readyState)&&n()},n,e,function(t){document.documentElement.appendChild(t)})}("mango-callback");</script>
-->
<!-- <script async src="//widgets.mango-office.ru/site/31170"></script>
для включения манго расскоментируй это -->

<script>
    (function () {
        let CFSAS = function () {
          this.cUrls = ["order.php"];
          this.cAjaxSuccessHandler = function (e, q, w) {
            let {
              addOfflineRequest = () => {
                console.warn("Method Comagic.addOfflineRequest is not defined");
              },
              sitePhoneCall = () => {
                console.warn("Method Comagic.sitePhoneCall is not defined");
              },
            } = window.Comagic || {};
            const fieldMap = {
              name: ["order_name"],
              phone: ["order_phone"],
              email: [],
              message: [],
              form_name: [],
            };
            let cData = { message: "" };
            let isUrl = this.cUrls.some((element) => w.url.includes(element));
            if (!isUrl) {
              return;
            }
            let cFormData = [];
            if (w.type == "POST") {
              if (w.data instanceof FormData) {
                cFormData = w.data;
              } else {
                let arr = w.data.split("&");
                arr.forEach((element) => {
                  let ta = element.split("=");
                  cFormData.push([
                    decodeURIComponent(ta[0]),
                    decodeURIComponent(ta[1]),
                  ]);
                });
              }
            } else if (w.type == "GET") {
              w.url
                .split("?")[1]
                .split("&")
                .forEach((element) => {
                  let ta = element.split("=");
                  cFormData.push([
                    decodeURIComponent(ta[0]),
                    decodeURIComponent(ta[1]),
                  ]);
                });
            }
            for (let [name, value] of cFormData) {
              for (const key in fieldMap) {
                if (
                  Object.hasOwnProperty.call(fieldMap, key) &&
                  fieldMap[key].includes(name)
                ) {
                  key == "message"
                    ? (cData[key] += `${value}; `)
                    : (cData[key] = value);
                }
              }
            }// Добавим только URL на новой строке
            let originalUrl = new URL(window.location.href);
            let domain = originalUrl.hostname;

            if (domain === "xn--d1acsmafifm.xn--p1ai") {
              domain = "делоспорт.рф";
            }

            let decodedUrl = `${originalUrl.protocol}//${domain}${originalUrl.pathname}${originalUrl.search}`;
            cData.message += `URL: ${decodedUrl}`;

            addOfflineRequest(cData);
          };

          this.init = function () {
            if (typeof $ == "undefined" && typeof jQuery == "undefined") {
              throw new Error("$ or jQuery is not avalible");
              return;
            }
            if (typeof $ == "function") {
              $(document).on("ajaxSuccess", this.cAjaxSuccessHandler.bind(this));
            } else {
                jQuery(document).on("ajaxSuccess", this.cAjaxSuccessHandler.bind(this));
            }
          };
        };
        let ComagicFormsSenderAS = new CFSAS();
        if (
          ["complete", "loaded", "interactive"].indexOf(document.readyState) !== -1
        ) {
          ComagicFormsSenderAS.init();
        } else {
          document.addEventListener(
            "DOMContentLoaded",
            ComagicFormsSenderAS.init.bind(ComagicFormsSenderAS)
          );
        }
      })();
      (function () {
        let CFSJS = function () {
          this.beforeSubmitHandler = function (e) {
            this.cFormData = e.detail.instance.getFormData();
          };
          this.afterSubmitHandler = function (e) {
            let {
              addOfflineRequest = () => {
                console.warn("Method Comagic.addOfflineRequest is not defined");
              },
              sitePhoneCall = () => {
                console.warn("Method Comagic.sitePhoneCall is not defined");
              },
            } = window.Comagic || {};
            if (e.detail.instance.selector.id === 'cf_19' || e.detail.instance.selector.id === 'cf_20') {
return; // Не выполняем код для форм 20 и 21
}

            const fieldMap = {
              name: ["cf[Имя]"],
              phone: ["cf[Номер телефона]"],
              email: [],
              message: [],
              form_name: [],
            };
            let cData = { message: "" };
            for (let [name, value] of this.cFormData) {
              for (const key in fieldMap) {
                if (
                  Object.hasOwnProperty.call(fieldMap, key) &&
                  fieldMap[key].includes(name)
                ) {
                  key == "message"
                    ? (cData[key] += `${value}; `)
                    : (cData[key] = value);
                }
              }
            }
            addOfflineRequest(cData);
          };

          this.init = function () {
            document.addEventListener(
              "ConvertFormsBeforeSubmit",
              this.beforeSubmitHandler.bind(this)
            );
            document.addEventListener(
              "ConvertFormsSuccess",
              this.afterSubmitHandler.bind(this)
            );
          };
        };
        let ComagicFormsSenderJS = new CFSJS();
        if (
          ["complete", "loaded", "interactive"].indexOf(document.readyState) !== -1
        ) {
          ComagicFormsSenderJS.init();
        } else {
          document.addEventListener(
            "DOMContentLoaded",
            ComagicFormsSenderJS.init.bind(ComagicFormsSenderJS)
          );
        }
      })();
</script>

   <script>
    (function () {
        let CFSAS = function () {
          this.cUrls = ["lager_modal.php"];
          this.cAjaxSuccessHandler = function (e, q, w) {
            let {
              addOfflineRequest = () => {
                console.warn("Method Comagic.addOfflineRequest is not defined");
              },
              sitePhoneCall = () => {
                console.warn("Method Comagic.sitePhoneCall is not defined");
              },
            } = window.Comagic || {};
            const fieldMap = {
              name: ["lager_modal_name"],
              phone: ["lager_modal_phone"],
              email: [],
              message: [],
              form_name: [],
            };
            let cData = { message: "" };
            let isUrl = this.cUrls.some((element) => w.url.includes(element));
            if (!isUrl) {
              return;
            }
            let cFormData = [];
            if (w.type == "POST") {
              if (w.data instanceof FormData) {
                cFormData = w.data;
              } else {
                let arr = w.data.split("&");
                arr.forEach((element) => {
                  let ta = element.split("=");
                  cFormData.push([
                    decodeURIComponent(ta[0]),
                    decodeURIComponent(ta[1]),
                  ]);
                });
              }
            } else if (w.type == "GET") {
              w.url
                .split("?")[1]
                .split("&")
                .forEach((element) => {
                  let ta = element.split("=");
                  cFormData.push([
                    decodeURIComponent(ta[0]),
                    decodeURIComponent(ta[1]),
                  ]);
                });
            }
            for (let [name, value] of cFormData) {
              for (const key in fieldMap) {
                if (
                  Object.hasOwnProperty.call(fieldMap, key) &&
                  fieldMap[key].includes(name)
                ) {
                  key == "message"
                    ? (cData[key] += `${value}; `)
                    : (cData[key] = value);
                }
              }
            }
            // Добавляем lager_modal_text + URL, если есть такое поле
            let textValue = "";
            for (let [name, value] of cFormData) {
              if (name === "lager_modal_text") {
                textValue = value;
                break;
              }
            }

            // Декодируем домен, если нужно
            let originalUrl = new URL(window.location.href);
            let domain = originalUrl.hostname;
            if (domain === "xn--d1acsmafifm.xn--p1ai") {
              domain = "делоспорт.рф";
            }
            let decodedUrl = `${originalUrl.protocol}//${domain}${originalUrl.pathname}${originalUrl.search}`;

            // Формируем message (с новой строки)
            cData.message += `Пожелание: ${textValue}\nURL: ${decodedUrl}`;

            addOfflineRequest(cData);
          };

          this.init = function () {
            if (typeof $ == "undefined" && typeof jQuery == "undefined") {
              throw new Error("$ or jQuery is not avalible");
              return;
            }
            if (typeof $ == "function") {
              $(document).on("ajaxSuccess", this.cAjaxSuccessHandler.bind(this));
            } else {
                jQuery(document).on("ajaxSuccess", this.cAjaxSuccessHandler.bind(this));
            }
          };
        };
        let ComagicFormsSenderAS = new CFSAS();
        if (
          ["complete", "loaded", "interactive"].indexOf(document.readyState) !== -1
        ) {
          ComagicFormsSenderAS.init();
        } else {
          document.addEventListener(
            "DOMContentLoaded",
            ComagicFormsSenderAS.init.bind(ComagicFormsSenderAS)
          );
        }
      })();

</script>

 <script>
    (function () {
        let CFSAS = function () {
          this.cUrls = ["lager.php"];
          this.cAjaxSuccessHandler = function (e, q, w) {
            let {
              addOfflineRequest = () => {
                console.warn("Method Comagic.addOfflineRequest is not defined");
              },
              sitePhoneCall = () => {
                console.warn("Method Comagic.sitePhoneCall is not defined");
              },
            } = window.Comagic || {};
            const fieldMap = {
              name: ["lager_name"],
              phone: ["lager_phone"],
              email: [],
              message: [],
              form_name: [],
            };
            let cData = { message: "" };
            let isUrl = this.cUrls.some((element) => w.url.includes(element));
            if (!isUrl) {
              return;
            }
            let cFormData = [];
            if (w.type == "POST") {
              if (w.data instanceof FormData) {
                cFormData = w.data;
              } else {
                let arr = w.data.split("&");
                arr.forEach((element) => {
                  let ta = element.split("=");
                  cFormData.push([
                    decodeURIComponent(ta[0]),
                    decodeURIComponent(ta[1]),
                  ]);
                });
              }
            } else if (w.type == "GET") {
              w.url
                .split("?")[1]
                .split("&")
                .forEach((element) => {
                  let ta = element.split("=");
                  cFormData.push([
                    decodeURIComponent(ta[0]),
                    decodeURIComponent(ta[1]),
                  ]);
                });
            }
            for (let [name, value] of cFormData) {
              for (const key in fieldMap) {
                if (
                  Object.hasOwnProperty.call(fieldMap, key) &&
                  fieldMap[key].includes(name)
                ) {
                  key == "message"
                    ? (cData[key] += `${value}; `)
                    : (cData[key] = value);
                }
              }
            }
            // Добавляем lager_text + URL, если есть
            let textValue = "";
            for (let [name, value] of cFormData) {
              if (name === "lager_text") {
                textValue = value;
                break;
              }
            }

            // Декодируем домен (если РФ)
            let originalUrl = new URL(window.location.href);
            let domain = originalUrl.hostname;

            if (domain === "xn--d1acsmafifm.xn--p1ai") {
              domain = "делоспорт.рф";
            }

            let decodedUrl = `${originalUrl.protocol}//${domain}${originalUrl.pathname}${originalUrl.search}`;

            // Добавим пожелание и URL на новой строке
            cData.message += `Пожелание: ${textValue}\nURL: ${decodedUrl}`;

            addOfflineRequest(cData);
          };

          this.init = function () {
            if (typeof $ == "undefined" && typeof jQuery == "undefined") {
              throw new Error("$ or jQuery is not avalible");
              return;
            }
            if (typeof $ == "function") {
              $(document).on("ajaxSuccess", this.cAjaxSuccessHandler.bind(this));
            } else {
                jQuery(document).on("ajaxSuccess", this.cAjaxSuccessHandler.bind(this));
            }
          };
        };
        let ComagicFormsSenderAS = new CFSAS();
        if (
          ["complete", "loaded", "interactive"].indexOf(document.readyState) !== -1
        ) {
          ComagicFormsSenderAS.init();
        } else {
          document.addEventListener(
            "DOMContentLoaded",
            ComagicFormsSenderAS.init.bind(ComagicFormsSenderAS)
          );
        }
      })();

</script>

<script>
  (function () {
    let CFSAS = function () {
        this.cUrls = ["form.php"];
        this.cAjaxSuccessHandler = function (e, q, w) {
            let {
                addOfflineRequest = () => {
                    console.warn("Method Comagic.addOfflineRequest is not defined");
                },
                sitePhoneCall = () => {
                    console.warn("Method Comagic.sitePhoneCall is not defined");
                },
            } = window.Comagic || {};
            const fieldMap = {
                name: [],
                phone: [],
                email: [],
                message: [],
                form_name: [],
            };
            let cData = { message: "" };
            let isUrl = this.cUrls.some((element) => w.url.includes(element));
            if (!isUrl) {
                return;
            }
            let cFormData = [];
            if (w.type == "POST") {
                if (w.data instanceof FormData) {
                    cFormData = w.data;
                } else {
                    let arr = w.data.split("&");
                    arr.forEach((element) => {
                        let ta = element.split("=");
                        cFormData.push([
                            decodeURIComponent(ta[0]),
                            decodeURIComponent(ta[1]),
                        ]);
                    });
                }
            } else if (w.type == "GET") {
                w.url
                    .split("?")[1]
                    .split("&")
                    .forEach((element) => {
                        let ta = element.split("=");
                        cFormData.push([
                            decodeURIComponent(ta[0]),
                            decodeURIComponent(ta[1]),
                        ]);
                    });
            }
            let hasMessage = false;

            let originalUrl = new URL(window.location.href);
            let domain = originalUrl.hostname;

            if (domain === "xn--d1acsmafifm.xn--p1ai") {
              domain = "делоспорт.рф";
            }

            let decodedUrl = `${originalUrl.protocol}//${domain}${originalUrl.pathname}${originalUrl.search}`;
            // Extract name and phone based on field names with prefix form_
           // Extract name and phone based on field names with prefix form_
          cFormData.forEach(([name, value]) => {
            if (name.startsWith("form_")) {
              if (name.includes("imya") || name.includes("name")) {
                cData.name = value;
              }
              if (name.includes("telefon") || name.includes("phone")) {
                cData.phone = value;
              }
              if (
                name.includes("komment") ||
                name.includes("comment") ||
                name.includes("vopros")
              ) {
                cData.message = `${value}\nURL: ${decodedUrl}`;
                hasMessage = true;
              }
            }
          });

          // Если поля нет — отправим только URL
          if (!hasMessage) {
            cData.message = `URL: ${decodedUrl}`;
          }


            addOfflineRequest(cData);
        };

        this.init = function () {
            if (typeof $ == "undefined" && typeof jQuery == "undefined") {
                throw new Error("$ or jQuery is not avalible");
                return;
            }
            if (typeof $ == "function") {
                $(document).on("ajaxSuccess", this.cAjaxSuccessHandler.bind(this));
            } else {
                jQuery(document).on("ajaxSuccess", this.cAjaxSuccessHandler.bind(this));
            }
        };
    };
    let ComagicFormsSenderAS = new CFSAS();
    if (
        ["complete", "loaded", "interactive"].indexOf(document.readyState) !== -1
    ) {
        ComagicFormsSenderAS.init();
    } else {
        document.addEventListener(
            "DOMContentLoaded",
            ComagicFormsSenderAS.init.bind(ComagicFormsSenderAS)
        );
    }
})();
</script>


  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

  <div class="cookie-banner" id="cookieBanner">
    <div class="cookie-banner__content">
        Мы используем файлы cookie чтобы сделать наш сайт более удобным для вас.
        Продолжая использование сайта, вы даёте согласие на использование файлов cookie.
        Подробная информация приведена в <a href="https://делоспорт.рф/images/pdf/cookie.pdf" target="_blank">соответствующих правилах</a>.

        <div class="cookie-banner__actions">
            <a id="cookieAgree" class="cookie-banner__btn">Согласен</a>
        </div>
    </div>
</div>
<!-- calltouch requsets -->
<script>
    Element.prototype.matches || (Element.prototype.matches = Element.prototype.matchesSelector || Element.prototype.webkitMatchesSelector || Element.prototype.mozMatchesSelector || Element.prototype.msMatchesSelector), Element.prototype.closest || (Element.prototype.closest = function (e) { for (var t = this; t;) { if (t.matches(e)) return t; t = t.parentElement } return null });
    var ct_get_val = function (form, selector) { if (!!form.querySelector(selector)) { return form.querySelector(selector).value; } else { return ''; } }
    document.addEventListener('click', function (e) {
        var t_el = e.target;
        if (t_el.closest('form a[id*="submit"]')) {
            try {
                var form = t_el.closest('form');
                var fio = ct_get_val(form, 'input#order_name, input[name="klient"], input[id*="name"]');
                var phone = ct_get_val(form, 'input#order_phone, input[name="telefon"], input[id*="phone"]');
                var ct_site_id = '80942';
                var sub = document.title;
                var ct_data = {
                    fio: fio,
                    phoneNumber: phone,
                    subject: sub,
                    requestUrl: location.href,
                    sessionId: window.call_value
                };
                var post_data = Object.keys(ct_data).reduce(function (a, k) { if (!!ct_data[k]) { a.push(k + '=' + encodeURIComponent(ct_data[k])); } return a }, []).join('&');
                var CT_URL = 'https://api.calltouch.ru/calls-service/RestAPI/requests/' + ct_site_id + '/register/';
                var app_check = !!form.querySelector('input#app') ? form.querySelector('input#app').checked : true;
                var app_cookie_check = !!form.querySelector('input#app_cookie') ? form.querySelector('input#app_cookie').checked : true;
                var ct_valid = !!phone && !!fio && app_check && app_cookie_check;
                console.log(ct_data, ct_valid);
                if (ct_valid && !window.ct_snd_flag) {
                    window.ct_snd_flag = 1; setTimeout(function () { window.ct_snd_flag = 0; }, 20000);
                    var request = window.ActiveXObject ? new ActiveXObject("Microsoft.XMLHTTP") : new XMLHttpRequest();
                    request.open("POST", CT_URL, false); request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                    request.send(post_data);
                }
            } catch (e) { console.log(e); }
        }
    });
</script>
<!-- calltouch requsets -->
  </body>
  <script>
document.addEventListener("DOMContentLoaded", function() {

    // если пользователь уже согласился — скрываем баннер
    if (localStorage.getItem("cookieAccepted") === "yes") {
        return;
    }

    // иначе показываем баннер
    document.getElementById("cookieBanner").style.display = "block";

    // обработчик кнопки
    document.getElementById("cookieAgree").addEventListener("click", function() {
        localStorage.setItem("cookieAccepted", "yes");
        document.getElementById("cookieBanner").style.display = "none";
    });

});
</script>
</html>
