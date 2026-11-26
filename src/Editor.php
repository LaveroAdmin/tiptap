<?php

namespace LaveroAdmin\Admin\TipTap;

use LaveroAdmin\Admin\Form\Field\Textarea;

class Editor extends Textarea
{
    protected $view = 'lavero-admin-tiptap::editor';

    public function height($height): static
    {
        $this->options['height'] = (int) $height;
        return $this;
    }

    public function render()
    {
        $height = (int) ($this->options['height'] ?? 320);
        $mediaUrl = admin_url('media') . '?select=true&close=true&fn=window.opener.' . $this->id . '_selectFile';

        $this->script = <<<JS
(function() {
    var textarea = document.getElementById('{$this->id}');
    var editorBox = document.getElementById('{$this->id}_tiptap');
    var toolbar = document.getElementById('{$this->id}_toolbar');
    if (!textarea || !editorBox || !toolbar) return;

    editorBox.style.minHeight = '{$height}px';
    editorBox.innerHTML = textarea.value || '<p></p>';

    function sync() {
        textarea.value = editorBox.innerHTML;
    }

    editorBox.addEventListener('input', sync);
    editorBox.addEventListener('blur', sync);

    toolbar.querySelectorAll('[data-cmd]').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var cmd = this.dataset.cmd;
            var val = this.dataset.val || null;
            if (cmd === 'createLink') {
                val = prompt('URL:');
                if (!val) return;
            }
            document.execCommand(cmd, false, val);
            editorBox.focus();
            sync();
        });
    });

    var mediaBtn = toolbar.querySelector('[data-media-btn]');
    if (mediaBtn) {
        mediaBtn.addEventListener('click', function(e) {
            e.preventDefault();
            window.open('{$mediaUrl}', 'MediaManager', 'width=960,height=640');
        });
    }

    window.{$this->id}_selectFile = function(url, name) {
        editorBox.focus();
        var isImg = /\.(jpg|jpeg|png|gif|webp|svg)(\?.*)?$/i.test(url);
        if (isImg) {
            document.execCommand('insertImage', false, url);
        } else {
            document.execCommand('createLink', false, url);
        }
        sync();
    };

    if (window.admin && window.admin.form) {
        admin.form.addSaveCallback(sync);
    }
})();
JS;

        return parent::render();
    }
}
