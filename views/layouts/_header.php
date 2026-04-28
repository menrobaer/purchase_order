<?php

use app\models\User;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$user = Yii::$app->user->isGuest
  ? null
  : User::findOne(Yii::$app->user->identity->id);
?>
<header id="page-topbar">
  <div class="layout-width">
    <div class="navbar-header">
      <div class="d-flex">
        <div class="navbar-brand-box horizontal-logo">
          <a href="<?= Yii::$app->homeUrl ?>" class="logo logo-dark">
            <span class="logo-sm">
              <img src="<?= Yii::getAlias(
                          '@web',
                        ) ?>/images/logo-sm.png" alt="" height="22">
            </span>
            <span class="logo-lg">
              <img src="<?= Yii::getAlias(
                          '@web',
                        ) ?>/images/logo-dark.png" alt="" height="22">
            </span>
          </a>

          <a href="<?= Yii::$app->homeUrl ?>" class="logo logo-light">
            <span class="logo-sm">
              <img src="<?= Yii::getAlias(
                          '@web',
                        ) ?>/images/logo-sm.png" alt="" height="22">
            </span>
            <span class="logo-lg">
              <img src="<?= Yii::getAlias(
                          '@web',
                        ) ?>/images/logo-light.png" alt="" height="22">
            </span>
          </a>
        </div>

        <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger" id="topnav-hamburger-icon">
          <span class="hamburger-icon">
            <span></span>
            <span></span>
            <span></span>
          </span>
        </button>
      </div>

      <?php
      $appLanguages = Yii::$app->params['appLanguages'] ?? ['en-US' => 'English', 'km-KH' => 'Khmer'];
      $currentLang = Yii::$app->language;
      $currentUrl  = Yii::$app->request->url;
      $langFlags   = [
        'en-US' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 30" width="20" height="10"><clipPath id="a"><path d="M0 0h60v30H0z"/></clipPath><clipPath id="b"><path d="M30 15h30v15H30zM0 0h30v15H0z"/></clipPath><g clip-path="url(#a)"><path d="M0 0v30h60V0z" fill="#012169"/><path d="M0 0l60 30m0-30L0 30" stroke="#fff" stroke-width="6"/><path d="M0 0l60 30m0-30L0 30" clip-path="url(#b)" stroke="#C8102E" stroke-width="4"/><path d="M30 0v30M0 15h60" stroke="#fff" stroke-width="10"/><path d="M30 0v30M0 15h60" stroke="#C8102E" stroke-width="6"/></g></svg>',
        'km-KH' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 900 600" width="20" height="13"><rect width="900" height="600" fill="#032EA1"/><rect y="150" width="900" height="300" fill="#E00025"/><g fill="#fff" transform="translate(450,300)">
            <!-- simplified Angkor Wat silhouette -->
            <rect x="-90" y="-60" width="180" height="60"/>
            <rect x="-6" y="-100" width="12" height="40"/>
            <rect x="-36" y="-85" width="12" height="25"/>
            <rect x="24" y="-85" width="12" height="25"/>
            <rect x="-66" y="-75" width="12" height="15"/>
            <rect x="54" y="-75" width="12" height="15"/>
          </g></svg>',
      ];
      ?>
      <div class="d-flex align-items-center ms-auto me-2">
        <div class="dropdown header-item">
          <button type="button" class="btn btn-ghost-secondary d-flex align-items-center gap-1 px-2" id="lang-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <?= $langFlags[$currentLang] ?? $langFlags['en-US'] ?>
            <span class="d-none d-sm-inline-block ms-1 fw-medium fs-13"><?= Html::encode($appLanguages[$currentLang] ?? 'EN') ?></span>
            <i class="ri-arrow-down-s-line fs-14"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-end" aria-labelledby="lang-dropdown">
            <h6 class="dropdown-header"><?= Yii::t('app', 'language') ?></h6>
            <?php foreach ($appLanguages as $code => $label): ?>
              <a class="dropdown-item d-flex align-items-center gap-2 <?= $currentLang === $code ? 'active' : '' ?>" href="<?= Url::to(['site/set-language', 'lang' => $code, 'returnUrl' => $currentUrl]) ?>">
                <?= $langFlags[$code] ?? '' ?>
                <span><?= Html::encode($label) ?></span>
                <?php if ($currentLang === $code): ?>
                  <i class="ri-check-line ms-auto text-success"></i>
                <?php endif; ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <?php if ($user): ?>
        <div class="dropdown ms-sm-3 header-item topbar-user">
          <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <span class="d-flex align-items-center">
              <img class="rounded-circle header-profile-user" src="<?= $user->getImagePath() ?>" alt="Header Avatar">
              <span class="text-start ms-xl-2">
                <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text"><?= Html::encode(
                                                                                        $user->first_name . ' ' . $user->last_name,
                                                                                      ) ?></span>
                <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text"><?= $user->role_id ==
                                                                                1
                                                                                ? Yii::t('app', 'admin')
                                                                                : Yii::t('app', 'user') ?></span>
              </span>
            </span>
          </button>
          <div class="dropdown-menu dropdown-menu-end">
            <!-- item-->
            <h6 class="dropdown-header"><?= Yii::t('app', 'welcome_user', ['name' => Html::encode($user->first_name)]) ?></h6>
            <a class="dropdown-item" href="<?= Url::to([
                                              'user/profile',
                                            ]) ?>"><i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span class="align-middle"><?= Yii::t('app', 'profile') ?></span></a>
            <!-- <a class="dropdown-item" href="apps-tasks-kanban.html"><i class="mdi mdi-calendar-check-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Taskboard</span></a> -->
            <div class="dropdown-divider"></div>
            <!-- <a class="dropdown-item" href="pages-profile-settings.html"><span class="badge bg-success-subtle text-success mt-1 float-end">New</span><i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Settings</span></a> -->
            <a class="dropdown-item" href="#" id="header-logout" data-logout-url="<?= Url::to(
                                                                                    ['site/logout'],
                                                                                  ) ?>"><i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout"><?= Yii::t('app', 'logout') ?></span></a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</header>
<?php
$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
$logoutTitle = Yii::t('app', 'log_out_confirm_title');
$logoutText = Yii::t('app', 'log_out_confirm_text');
$logoutConfirm = Yii::t('app', 'yes_log_out');
$cancel = Yii::t('app', 'cancel');
$this->registerJs(
  <<<JS
  function setupLogoutHandler() {
    var logoutLink = document.getElementById('header-logout');
    if (!logoutLink) {
      return;
    }
    
    function submitLogout(e) {
      e.preventDefault();
      e.stopPropagation();
      
      var logoutUrl = logoutLink.getAttribute('data-logout-url');
      var form = document.createElement('form');
      form.method = 'POST';
      form.action = logoutUrl;
      form.style.display = 'none';
      
      var csrfInput = document.createElement('input');
      csrfInput.type = 'hidden';
      csrfInput.name = "{$csrfParam}";
      csrfInput.value = "{$csrfToken}";
      form.appendChild(csrfInput);
      
      document.body.appendChild(form);
      form.submit();
    }
    
    logoutLink.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      
      if (typeof Swal === 'undefined') {
        submitLogout(e);
        return;
      }
      
      Swal.fire({
        title: '$logoutTitle',
        text: '$logoutText',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '$logoutConfirm',
        cancelButtonText: '$cancel',
      }).then(function (result) {
        if (result.isConfirmed) {
          submitLogout(e);
        }
      });
    });
  }
  
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupLogoutHandler);
  } else {
    setupLogoutHandler();
  }
  JS,
);


?>