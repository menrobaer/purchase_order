<?php

use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $notStarted */
/** @var array $readyForDelivery */
/** @var array $inDelivery */
/** @var array $completed */
/** @var int $daysToShow */

$this->title = Yii::t('app', 'delivery');
$this->params['breadcrumbs'][] = $this->title;

echo \app\widgets\Modal::widget([
  'id' => 'modal-invoice',
  'size' => 'modal-xl',
]);
?>

<style>
  .kanban-wrapper {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 120px);
    gap: 1rem;
  }

  .kanban-board-header {
    flex-shrink: 0;
  }

  .kanban-board {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5rem;
    padding: 1rem;
    flex: 1;
    overflow-x: auto;
    overflow-y: auto;
  }

  .kanban-column {
    background: #f5f7fa;
    border-radius: 0.5rem;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    height: 100%;
  }

  .kanban-column-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid #dee2e6;
  }

  .kanban-column-title {
    font-weight: 600;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .kanban-count-badge {
    display: inline-block;
    background: #007bff;
    color: white;
    border-radius: 1rem;
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
    font-weight: 500;
  }

  .kanban-items {
    flex: 1;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
    min-height: 0;
    max-height: calc(100vh - 320px);
  }

  .kanban-item {
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 0.5rem 0.75rem;
    cursor: grab;
    transition: all 0.2s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
  }

  .kanban-item:hover {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
    transform: translateY(-2px);
  }

  .kanban-item.dragging {
    opacity: 0.5;
    cursor: grabbing;
  }

  .kanban-items.drag-over {
    background-color: #e7f3ff;
    border-radius: 0.375rem;
    outline: 2px dashed #0d6efd;
  }

  .kanban-item-code {
    font-weight: 600;
    color: #0d6efd;
    font-size: 0.85rem;
  }

  .kanban-item-customer {
    font-size: 0.8rem;
    color: #495057;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .kanban-item-amount {
    font-weight: 600;
    color: #198754;
    font-size: 0.85rem;
    white-space: nowrap;
  }

  .kanban-item-date {
    font-size: 0.75rem;
    color: #6c757d;
  }

  .kanban-item-delivery {
    font-size: 0.75rem;
    color: #6c757d;
  }

  .kanban-item-actions {
    display: flex;
    gap: 0.25rem;
    margin-top: 0.4rem;
  }

  .kanban-item-actions button,
  .kanban-item-actions a {
    flex: 1;
    font-size: 0.7rem;
    padding: 0.2rem 0.4rem;
  }

  .kanban-add-btn {
    margin-top: auto;
    padding-top: 1rem;
  }

  .kanban-add-btn button {
    width: 100%;
  }

  .kanban-column.status-active {
    border-top: 3px solid #ffc107;
  }

  .kanban-column.status-ready {
    border-top: 3px solid #fd7e14;
  }

  .kanban-column.status-process {
    border-top: 3px solid #0d6efd;
  }

  .kanban-column.status-paid {
    border-top: 3px solid #198754;
  }

  @media (max-width: 991.98px) {
    .kanban-wrapper {
      height: auto;
      min-height: calc(100vh - 120px);
    }

    .kanban-board-header .d-flex {
      flex-direction: column;
      align-items: flex-start !important;
      gap: 0.75rem;
    }

    .kanban-board {
      display: flex;
      gap: 0.75rem;
      padding: 0.75rem;
      overflow-x: auto;
      overflow-y: auto;
      scroll-snap-type: x mandatory;
      -webkit-overflow-scrolling: touch;
    }

    .kanban-column {
      flex: 0 0 85vw;
      min-width: 280px;
      max-width: 340px;
      height: auto;
      max-height: calc(100vh - 240px);
      scroll-snap-align: start;
    }

    .kanban-items {
      max-height: calc(100vh - 380px);
    }
  }

  @media (max-width: 575.98px) {
    .kanban-board {
      gap: 0.5rem;
      padding: 0.5rem;
    }

    .kanban-column {
      flex-basis: 90vw;
      min-width: 260px;
      padding: 0.75rem;
      max-height: none;
    }

    .kanban-column-title {
      font-size: 0.85rem;
    }

    .kanban-item {
      padding: 0.5rem;
    }

    .kanban-item .d-flex {
      flex-wrap: wrap;
      gap: 0.25rem;
    }

    .kanban-item-customer {
      max-width: 100%;
      white-space: normal;
      line-height: 1.2;
    }

    .kanban-item-actions {
      flex-direction: column;
      gap: 0.35rem;
    }

    .kanban-item-actions button,
    .kanban-item-actions a {
      width: 100%;
      font-size: 0.75rem;
      padding: 0.3rem 0.45rem;
    }

    .kanban-add-btn {
      padding-top: 0.75rem;
    }
  }
</style>

<div class="kanban-wrapper">

  <div class="kanban-board-header">
    <div class="d-flex align-items-center justify-content-between px-3 pt-2">
      <div>
        <h4 class="mb-0"><?= Yii::t('app', 'delivery') ?></h4>
        <small class="text-muted"><?= Yii::t('app', 'delivery_showing_last_days', ['days' => $daysToShow]) ?></small>
      </div>
      <a href="<?= Url::to(['invoice/index']) ?>" class="btn btn-sm btn-outline-secondary">
        <i class="ri-list-view"></i> <?= Yii::t('app', 'list_view') ?>
      </a>
    </div>
  </div>

  <!-- Kanban Board -->
  <div class="kanban-board">
    <!-- Not Started Column -->
    <div class="kanban-column status-active" data-status="<?= \app\models\Invoice::DELIVERY_STATUS_NOT_STARTED ?>">
      <div class="kanban-column-header">
        <span class="kanban-column-title">
          <i class="ri-checkbox-blank-circle-fill" style="color: #ffc107; font-size: 0.75rem;"></i>
          <?= Yii::t('app', 'in_preparing') ?>
        </span>
        <span class="kanban-count-badge"><?= count($notStarted) ?></span>
      </div>

      <div class="kanban-items" data-status="<?= \app\models\Invoice::DELIVERY_STATUS_NOT_STARTED ?>">
        <?php foreach ($notStarted as $invoice): ?>
          <?= $this->render('_kanban_item', [
            'invoice' => $invoice,
            'allowEdit' => true,
          ]) ?>
        <?php endforeach; ?>
      </div>

      <div class="kanban-add-btn">
        <button type="button" class="btn btn-outline-primary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#modal-invoice" data-title="<?= Yii::t('app', 'add_invoice') ?>" data-url="<?= Url::to(['invoice/create', 'type' => 'modal']) ?>">
          <i class="ri-add-line"></i> <?= Yii::t('app', 'add_invoice') ?>
        </button>
      </div>
    </div>

    <!-- Ready for Delivery Column -->
    <div class="kanban-column status-ready" data-status="<?= \app\models\Invoice::DELIVERY_STATUS_READY_FOR_DELIVERY ?>">
      <div class="kanban-column-header">
        <span class="kanban-column-title">
          <i class="ri-checkbox-blank-circle-fill" style="color: #fd7e14; font-size: 0.75rem;"></i>
          <?= Yii::t('app', 'ready_for_delivery') ?>
        </span>
        <span class="kanban-count-badge"><?= count($readyForDelivery) ?></span>
      </div>

      <div class="kanban-items" data-status="<?= \app\models\Invoice::DELIVERY_STATUS_READY_FOR_DELIVERY ?>">
        <?php foreach ($readyForDelivery as $invoice): ?>
          <?= $this->render('_kanban_item', [
            'invoice' => $invoice,
            'allowEdit' => true,
          ]) ?>
        <?php endforeach; ?>
      </div>

      <div class="kanban-add-btn">
        <button type="button" class="btn btn-outline-primary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#modal-invoice" data-title="<?= Yii::t('app', 'add_invoice') ?>" data-url="<?= Url::to(['invoice/create', 'type' => 'modal']) ?>">
          <i class="ri-add-line"></i> <?= Yii::t('app', 'add_invoice') ?>
        </button>
      </div>
    </div>

    <!-- In-Delivery Column -->
    <div class="kanban-column status-process" data-status="<?= \app\models\Invoice::DELIVERY_STATUS_IN_DELIVERY ?>">
      <div class="kanban-column-header">
        <span class="kanban-column-title">
          <i class="ri-checkbox-blank-circle-fill" style="color: #0d6efd; font-size: 0.75rem;"></i>
          <?= Yii::t('app', 'in_delivery') ?>
        </span>
        <span class="kanban-count-badge"><?= count($inDelivery) ?></span>
      </div>

      <div class="kanban-items" data-status="<?= \app\models\Invoice::DELIVERY_STATUS_IN_DELIVERY ?>">
        <?php foreach ($inDelivery as $invoice): ?>
          <?= $this->render('_kanban_item', [
            'invoice' => $invoice,
            'allowEdit' => true,
          ]) ?>
        <?php endforeach; ?>
      </div>

      <div class="kanban-add-btn">
        <button type="button" class="btn btn-outline-primary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#modal-invoice" data-title="<?= Yii::t('app', 'add_invoice') ?>" data-url="<?= Url::to(['invoice/create', 'type' => 'modal']) ?>">
          <i class="ri-add-line"></i> <?= Yii::t('app', 'add_invoice') ?>
        </button>
      </div>
    </div>

    <!-- Completed Column -->
    <div class="kanban-column status-paid" data-status="<?= \app\models\Invoice::DELIVERY_STATUS_FINISHED ?>">
      <div class="kanban-column-header">
        <span class="kanban-column-title">
          <i class="ri-checkbox-blank-circle-fill" style="color: #198754; font-size: 0.75rem;"></i>
          <?= Yii::t('app', 'completed') ?>
        </span>
        <span class="kanban-count-badge"><?= count($completed) ?></span>
      </div>

      <div class="kanban-items" data-status="<?= \app\models\Invoice::DELIVERY_STATUS_FINISHED ?>">
        <?php foreach ($completed as $invoice): ?>
          <?= $this->render('_kanban_item', [
            'invoice' => $invoice,
            'allowEdit' => false,
          ]) ?>
        <?php endforeach; ?>
      </div>

      <div class="kanban-add-btn">
        <button type="button" class="btn btn-outline-primary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#modal-invoice" data-title="<?= Yii::t('app', 'add_invoice') ?>" data-url="<?= Url::to(['invoice/create', 'type' => 'modal']) ?>">
          <i class="ri-add-line"></i> <?= Yii::t('app', 'add_invoice') ?>
        </button>
      </div>
    </div>
  </div>
</div>

<?php
$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
$updateStatusUrl = Url::to(['update-status']);
$viewUrl = Url::to(['invoice/view']);
$js = <<<JS
let draggedElement = null;
let dragCounter = {}; // track enter/leave per zone to avoid child-element flicker

function setupDragListeners() {
  // Use event delegation on document so dynamically added items also work
  document.addEventListener('dragstart', function(e) {
    const item = e.target.closest('.kanban-item');
    if (!item) return;
    draggedElement = item;
    item.classList.add('dragging');
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', item.getAttribute('data-id'));
  });

  document.addEventListener('dragend', function(e) {
    const item = e.target.closest('.kanban-item');
    if (!item) return;
    item.classList.remove('dragging');
    // Clear any stale highlights
    document.querySelectorAll('.kanban-items').forEach(z => {
      z.classList.remove('drag-over');
    });
  });

  document.querySelectorAll('.kanban-items').forEach(zone => {
    dragCounter[zone.dataset.status] = 0;

    zone.addEventListener('dragover', function(e) {
      e.preventDefault();
      e.dataTransfer.dropEffect = 'move';
    });

    zone.addEventListener('dragenter', function(e) {
      e.preventDefault();
      dragCounter[this.dataset.status] = (dragCounter[this.dataset.status] || 0) + 1;
      this.classList.add('drag-over');
    });

    zone.addEventListener('dragleave', function(e) {
      dragCounter[this.dataset.status] = (dragCounter[this.dataset.status] || 1) - 1;
      if (dragCounter[this.dataset.status] <= 0) {
        dragCounter[this.dataset.status] = 0;
        this.classList.remove('drag-over');
      }
    });

    zone.addEventListener('drop', function(e) {
      e.preventDefault();
      dragCounter[this.dataset.status] = 0;
      this.classList.remove('drag-over');

      if (draggedElement) {
        const newStatus = this.getAttribute('data-status');
        const invoiceId = draggedElement.getAttribute('data-id');
        const oldZone = draggedElement.closest('.kanban-items');

        if (oldZone === this) return; // dropped in same column

        // Move item visually
        this.appendChild(draggedElement);

        // Update column counts
        updateColumnCount(oldZone);
        updateColumnCount(this);

        // Update status in database via AJAX
        updateInvoiceStatus(invoiceId, newStatus);

        draggedElement = null;
      }
    });
  });
}

function updateColumnCount(zone) {
  const col = zone.closest('.kanban-column');
  if (!col) return;
  const badge = col.querySelector('.kanban-count-badge');
  if (badge) badge.textContent = zone.querySelectorAll('.kanban-item').length;
}

function updateInvoiceStatus(invoiceId, newStatus) {
  fetch('$updateStatusUrl', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
      'X-Requested-With': 'XMLHttpRequest',
    },
    body: new URLSearchParams({
      'invoice_id': invoiceId,
      'status': newStatus,
      '$csrfParam': '$csrfToken',
    }),
  })
  .then(response => response.json())
  .then(data => {
    if (!data.success) {
      console.error('Failed to update status:', data.message);
      // Optionally reload the page on error
    }
  })
  .catch(error => console.error('Error:', error));
}

function viewInvoice(id) {
  // This function is no longer needed - use Modal widget's built-in jQuery handler
}

function editInvoice(id) {
  // This function is no longer needed - use Modal widget's built-in jQuery handler
}

// Initialize immediately (Yii registerJs runs at end of body, DOM is already ready)
setupDragListeners();

// Event delegation for view and edit buttons
document.addEventListener('click', function(e) {
  const viewBtn = e.target.closest('.view-invoice-btn');
  if (viewBtn) {
    const id = viewBtn.getAttribute('data-id');
    viewInvoice(id);
    return false;
  }
  
  const editBtn = e.target.closest('.edit-invoice-btn');
  if (editBtn) {
    const id = editBtn.getAttribute('data-id');
    editInvoice(id);
    return false;
  }
});

// Modal setup for add invoice
document.addEventListener('shown.bs.modal', function(e) {
  if (e.target.id === 'modal-invoice') {
    const button = e.relatedTarget;
    const title = button.getAttribute('data-title');
    const url = button.getAttribute('data-url');
    
    if (title && url) {
      document.querySelector('#modal-invoice .modal-title').textContent = title;
      // Load form via AJAX (would need implementation)
    }
  }
});
JS;

$this->registerJs($js);
?>