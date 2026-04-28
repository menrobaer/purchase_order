<?php

namespace app\widgets;

use Yii;
use yii\widgets\InputWidget;
use yii\bootstrap5\Html;

class ImageUploadWidget extends InputWidget
{
  public $placeholder = 'Upload Image';
  public $imageUrl;

  public function init()
  {
    parent::init();
    if (!$this->imageUrl) {
      $this->imageUrl = Yii::getAlias('@web/images/upload_image_dummy.jpeg');
    }
  }

  public function run()
  {
    if (empty($this->options['id'])) {
      $this->options['id'] = strtolower(
        $this->model->formName() . '-' . $this->attribute,
      );
    }

    $inputId = $this->options['id'];
    $previewId =
      strtolower($this->model->formName()) .
      "-{$this->attribute}" .
      '-image-preview';
    $this->options['accept'] = 'image/*';

    $removeFlagName = $this->model->formName() . "[remove_{$this->attribute}]";
    $removeFlagId = $inputId . '-remove-flag';
    $removeBtnId = $previewId . '-remove-btn';

    $defaultImageUrl = Yii::getAlias('@web/images/upload_image_dummy.jpeg');
    $objectFit = $this->imageUrl == $defaultImageUrl ? 'cover' : 'contain';
    echo Html::beginTag('div', ['class' => 'form-image-upload']);
    echo Html::beginTag('div', ['class' => 'preview']);
    echo Html::img($this->imageUrl, [
      'id' => $previewId,
      'style' => "object-fit: $objectFit",
    ]);
    echo Html::label(
      "<i class='bi bi-plus'></i> " . $this->placeholder,
      strtolower($this->model->formName() . '-' . $this->attribute),
      [
        'data-target' => $previewId,
        'class' => 'btn btn-default btn-sm px-4',
        'style' => 'border: 1px dashed;',
        'data-toggle' => 'tooltip',
        'title' => 'CLick to upload an image',
      ],
    );

    $hasImage = $this->imageUrl && $this->imageUrl !== $defaultImageUrl;
    $removeBtnDisplay = $hasImage ? 'block' : 'none';

    // Always render the Remove Photo button, but hide it by default
    echo Html::button('Remove Photo', [
      'type' => 'button',
      'id' => $removeBtnId,
      'class' => 'btn btn-danger btn-sm position-absolute',
      'style' => "top:10px; right:10px; z-index:2; display: $removeBtnDisplay;",
    ]);
    echo Html::hiddenInput($removeFlagName, '0', ['id' => $removeFlagId]);
    echo Html::endTag('div');
    echo Html::activeFileInput($this->model, $this->attribute, $this->options);
    echo Html::endTag('div');

    $defaultImageUrlJs = json_encode($defaultImageUrl);
    $this->getView()->registerJs(
      <<<JS
        (function() {
          var preview = document.getElementById('{$previewId}');
          var input = document.getElementById('{$inputId}');
          var removeBtn = document.getElementById('{$removeBtnId}');
          var removeFlag = document.getElementById('{$removeFlagId}');
          var defaultImageUrl = {$defaultImageUrlJs};

          if (!preview || !input) {
            return;
          }

          input.addEventListener('change', function(event) {
            if (event.target.files.length > 0) {
              var src = URL.createObjectURL(event.target.files[0]);
              preview.src = src;
              preview.style.display = 'block';
              preview.style.objectFit = 'contain';
              if (removeBtn) removeBtn.style.display = 'block';
              if (removeFlag) removeFlag.value = '0';
              preview.onload = function() {
                URL.revokeObjectURL(src);
              };
            } else {
              preview.src = defaultImageUrl;
              preview.style.objectFit = 'cover';
              if (removeBtn) removeBtn.style.display = 'none';
            }
          });

          if (removeBtn) {
            removeBtn.addEventListener('click', function() {
              preview.src = defaultImageUrl;
              preview.style.objectFit = 'cover';
              input.value = '';
              removeBtn.style.display = 'none';
              if (removeFlag) removeFlag.value = '1';
            });
          }
        })();
      JS,
      \yii\web\View::POS_END,
    );

    $this->getView()->registerCss(
      <<<CSS
      	.invalid-feedback {
      		display: block;
      	}
      	.form-image-upload {
      		width: 100%;
      		background: #fff;
      		border: 1px solid gainsboro;
      		border-radius: 8px;
      		/* box-shadow: -3px -3px 7px rgba(94, 104, 121, 0.377),
      		3px 3px 7px rgba(94, 104, 121, 0.377); */
      	}

      	.form-image-upload img {
      		width: 100%;
      		/* display: none; */
      		object-fit: contain;
      		height: 200px;
      		border-radius: 8px;
      	}

      	.form-image-upload input {
      		display: none;
      	}
      	.form-image-upload .preview {
      		position: relative;
      	}

      	.form-image-upload label {
      		position: absolute;
      		margin-bottom: 0;
      		bottom: 10px;
      		right: 10px;
      		z-index: 1;
      	}
      CSS,
    );
  }
}
