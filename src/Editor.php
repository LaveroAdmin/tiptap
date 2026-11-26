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
    var sourceBox = document.getElementById('{$this->id}_source');
    var toolbar = document.getElementById('{$this->id}_toolbar');
    var statsEl = document.getElementById('{$this->id}_stats');
    if (!textarea || !editorBox || !toolbar) return;

    var isSourceMode = false;
    editorBox.style.minHeight = '{$height}px';
    if (sourceBox) sourceBox.style.minHeight = '{$height}px';
    editorBox.innerHTML = textarea.value || '<p></p>';

    function updateStats() {
        if (!statsEl) return;
        var text = (editorBox.innerText || '').trim();
        var words = text ? text.split(/\s+/).length : 0;
        statsEl.textContent = words + ' words · ' + text.length + ' chars';
    }

    function sync() {
        if (isSourceMode && sourceBox) {
            editorBox.innerHTML = sourceBox.value;
        }
        textarea.value = editorBox.innerHTML;
        updateStats();
    }

    function updateActiveStates() {
        if (isSourceMode) return;
        toolbar.querySelectorAll('[data-state]').forEach(function(btn) {
            try {
                btn.classList.toggle('active', document.queryCommandState(btn.dataset.state));
            } catch (e) {}
        });
    }

    editorBox.addEventListener('input', sync);
    editorBox.addEventListener('blur', sync);
    editorBox.addEventListener('keyup', updateActiveStates);
    editorBox.addEventListener('mouseup', updateActiveStates);
    if (sourceBox) {
        sourceBox.addEventListener('input', function() {
            textarea.value = sourceBox.value;
        });
    }

    toolbar.querySelectorAll('[data-cmd]').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            if (isSourceMode) return;
            var cmd = this.dataset.cmd;
            var val = this.dataset.val || null;
            if (cmd === 'createLink') {
                val = prompt('URL:', 'https://');
                if (!val) return;
            }
            document.execCommand(cmd, false, val);
            editorBox.focus();
            sync();
            updateActiveStates();
        });
    });

    var blockSelect = toolbar.querySelector('[data-block-select]');
    if (blockSelect) {
        blockSelect.addEventListener('change', function() {
            if (isSourceMode) return;
            document.execCommand('formatBlock', false, this.value);
            editorBox.focus();
            sync();
        });
    }

    var colorPicker = toolbar.querySelector('[data-color-picker]');
    if (colorPicker) {
        colorPicker.addEventListener('input', function() {
            if (isSourceMode) return;
            document.execCommand('foreColor', false, this.value);
            sync();
        });
    }

    var inlineCodeBtn = toolbar.querySelector('[data-inline-code]');
    if (inlineCodeBtn) {
        inlineCodeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (isSourceMode) return;
            var sel = window.getSelection();
            if (sel && sel.rangeCount) {
                var text = sel.toString() || 'code';
                document.execCommand('insertHTML', false, '<code>' + text.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</code>');
                sync();
            }
        });
    }

    var tableBtn = toolbar.querySelector('[data-insert-table]');
    if (tableBtn) {
        tableBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (isSourceMode) return;
            var html = '<table><thead><tr><th>Header 1</th><th>Header 2</th><th>Header 3</th></tr></thead>' +
                '<tbody><tr><td>Cell 1</td><td>Cell 2</td><td>Cell 3</td></tr>' +
                '<tr><td>Cell 4</td><td>Cell 5</td><td>Cell 6</td></tr></tbody></table><p></p>';
            editorBox.focus();
            document.execCommand('insertHTML', false, html);
            sync();
        });
    }

    var sourceBtn = toolbar.querySelector('[data-toggle-source]');
    if (sourceBtn && sourceBox) {
        sourceBtn.addEventListener('click', function(e) {
            e.preventDefault();
            isSourceMode = !isSourceMode;
            sourceBtn.classList.toggle('active', isSourceMode);
            if (isSourceMode) {
                sourceBox.value = editorBox.innerHTML;
                editorBox.classList.add('d-none');
                sourceBox.classList.remove('d-none');
            } else {
                editorBox.innerHTML = sourceBox.value;
                sourceBox.classList.add('d-none');
                editorBox.classList.remove('d-none');
                sync();
            }
        });
    }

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
    updateStats();
})();
JS;

        return parent::render();
    }
}
