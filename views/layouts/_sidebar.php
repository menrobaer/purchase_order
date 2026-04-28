<?php

use yii\bootstrap5\Html;
use yii\helpers\Url;

$controller = Yii::$app->controller->id;
$action = Yii::$app->controller->action->id;
?>
<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
  <!-- LOGO -->
  <div class="navbar-brand-box">
    <a href="<?= Yii::$app->homeUrl ?>" class="logo logo-dark">
      <span class="logo-sm">
        <img src="<?= Yii::getAlias(
                    '@web',
                  ) ?>/images/logo-sm.png" alt="" height="40">
      </span>
      <span class="logo-lg">
        <img src="<?= Yii::getAlias(
                    '@web',
                  ) ?>/images/logo-dark.png" alt="" height="40">
      </span>
    </a>

    <a href="<?= Yii::$app->homeUrl ?>" class="logo logo-light">
      <span class="logo-sm">
        <img src="<?= Yii::getAlias(
                    '@web',
                  ) ?>/images/logo-sm.png" alt="" height="40">
      </span>
      <span class="logo-lg">
        <img src="<?= Yii::getAlias(
                    '@web',
                  ) ?>/images/logo-light.png" alt="" height="40">
      </span>
    </a>
    <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
      <i class="ri-record-circle-line"></i>
    </button>
  </div>

  <div id="scrollbar">
    <div class="container-fluid">
      <div id="two-column-menu">
      </div>
      <ul class="navbar-nav" id="navbar-nav">
        <li class="menu-title"><span><?= Yii::t('app', 'menu') ?></span></li>
        <li class="nav-item">
          <a class="nav-link menu-link <?= $controller == 'site' ? 'active' : '' ?>" href="<?= Yii::$app->homeUrl ?>">
            <i class="ri-dashboard-2-line"></i> <span><?= Yii::t('app', 'dashboard') ?></span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link menu-link <?= $controller == 'delivery' ? 'active' : '' ?>" href="<?= Url::to(['delivery/index']) ?>">
            <i class="ri-truck-line"></i> <span><?= Yii::t('app', 'delivery') ?></span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link menu-link <?= $controller == 'invoice' ? 'active' : '' ?>" href="<?= Url::to(['invoice/index']) ?>">
            <i class="ri-file-text-line"></i> <span><?= Yii::t('app', 'invoices') ?></span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link menu-link <?= $controller == 'product' ? 'active' : '' ?>" href="<?= Url::to(['product/index']) ?>">
            <i class="ri-apps-2-line"></i> <span><?= Yii::t('app', 'products') ?></span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link menu-link <?= $controller == 'customer' ? 'active' : '' ?>" href="<?= Url::to(['customer/index']) ?>">
            <i class="ri-team-line"></i> <span><?= Yii::t('app', 'customers') ?></span>
          </a>
        </li>
        <?php $isReport = $controller == 'report'; ?>
        <li class="nav-item">
          <a class="nav-link menu-link <?= $isReport ? 'active' : '' ?>" href="#sidebarReports" data-bs-toggle="collapse" role="button" aria-expanded="<?= $isReport ? 'true' : 'false' ?>" aria-controls="sidebarReports">
            <i class="ri-bar-chart-line"></i> <span><?= Yii::t('app', 'report') ?></span>
          </a>
          <div class="collapse menu-dropdown <?= $isReport ? 'show' : '' ?>" id="sidebarReports">
            <ul class="nav nav-sm flex-column">
              <li class="nav-item">
                <a href="<?= Url::to(['report/customer-revenue']) ?>" class="nav-link <?= $controller == 'report' && $action == 'customer-revenue' ? 'active' : '' ?>"><?= Yii::t('app', 'customer_revenue') ?></a>
              </li>
              <li class="nav-item">
                <a href="<?= Url::to(['report/sales']) ?>" class="nav-link <?= $controller == 'report' && $action == 'sales' ? 'active' : '' ?>"><?= Yii::t('app', 'sales') ?></a>
              </li>
            </ul>
          </div>
        </li>
        <?php $isSetting = in_array($controller, [
          'product-model',
          'product-category',
          'product-brand',
          'user',
          'user-permission',
          'outlet',
        ]); ?>
        <li class="nav-item">
          <a class="nav-link menu-link <?= $isSetting ? 'active' : '' ?>" href="#sidebarSettings" data-bs-toggle="collapse" role="button" aria-expanded="<?= $isSetting ? 'true' : 'false' ?>" aria-controls="sidebarSettings">
            <i class="ri-settings-2-line"></i> <span><?= Yii::t('app', 'setting') ?></span>
          </a>
          <div class="collapse menu-dropdown <?= $isSetting ? 'show' : '' ?>" id="sidebarSettings">
            <ul class="nav nav-sm flex-column">
              <li class="nav-item">
                <a href="<?= Url::to(['user/index']) ?>" class="nav-link <?= $controller == 'user' ? 'active' : '' ?>"><?= Yii::t('app', 'users') ?></a>
              </li>
              <li class="nav-item">
                <a href="<?= Url::to(['user-permission/index']) ?>" class="nav-link <?= $controller == 'user-permission' ? 'active' : '' ?>"><?= Yii::t('app', 'user_permission') ?></a>
              </li>
              <li class="nav-item">
                <a href="<?= Url::to(['outlet/index']) ?>" class="nav-link <?= $controller == 'outlet' ? 'active' : '' ?>"><?= Yii::t('app', 'outlet') ?></a>
              </li>
            </ul>
          </div>
        </li>

      </ul>
    </div>
    <!-- Sidebar -->
  </div>

  <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->