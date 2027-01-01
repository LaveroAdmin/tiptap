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
        $safeJsId = preg_replace('/[^a-zA-Z0-9_]/', '_', (string) $this->id) ?: 'tiptap';
        $mediaUrl = admin_url('media') . '?select=true&close=true&fn=window.parent.' . $safeJsId . '_selectFile';
        $jsonFlags = JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
        $i18nWords = json_encode(trans('lavero-admin-tiptap::tiptap.words'), $jsonFlags);
        $i18nChars = json_encode(trans('lavero-admin-tiptap::tiptap.chars'), $jsonFlags);
        $i18nUrlPrompt = json_encode(trans('lavero-admin-tiptap::tiptap.url_prompt'), $jsonFlags);
        $i18nMediaTitle = json_encode(trans('lavero-admin-tiptap::tiptap.media_manager'), $jsonFlags);
        $i18nClose = json_encode(trans('lavero-admin-tiptap::tiptap.close'), $jsonFlags);
        $i18nTableHtml = json_encode(
            '<table><thead><tr><th>' . e(trans('lavero-admin-tiptap::tiptap.table_header', ['num' => 1])) . '</th><th>' . e(trans('lavero-admin-tiptap::tiptap.table_header', ['num' => 2])) . '</th><th>' . e(trans('lavero-admin-tiptap::tiptap.table_header', ['num' => 3])) . '</th></tr></thead>'
            . '<tbody><tr><td>' . e(trans('lavero-admin-tiptap::tiptap.table_cell', ['num' => 1])) . '</td><td>' . e(trans('lavero-admin-tiptap::tiptap.table_cell', ['num' => 2])) . '</td><td>' . e(trans('lavero-admin-tiptap::tiptap.table_cell', ['num' => 3])) . '</td></tr>'
            . '<tr><td>' . e(trans('lavero-admin-tiptap::tiptap.table_cell', ['num' => 4])) . '</td><td>' . e(trans('lavero-admin-tiptap::tiptap.table_cell', ['num' => 5])) . '</td><td>' . e(trans('lavero-admin-tiptap::tiptap.table_cell', ['num' => 6])) . '</td></tr></tbody></table><p></p>',
            $jsonFlags
        );

        $this->script = <<<JS
(function() {
    var textarea = document.getElementById('{$this->id}');
    var editorBox = document.getElementById('{$this->id}_tiptap');
    var sourceBox = document.getElementById('{$this->id}_source');
    var toolbar = document.getElementById('{$this->id}_toolbar');
    var statsEl = document.getElementById('{$this->id}_stats');
    if (!textarea || !editorBox || !toolbar) return;
    if (editorBox.dataset.tiptapInitialized === '1') return;
    editorBox.dataset.tiptapInitialized = '1';

    var i18nWords = {$i18nWords};
    var i18nChars = {$i18nChars};
    var i18nUrlPrompt = {$i18nUrlPrompt};
    var i18nMediaTitle = {$i18nMediaTitle};
    var i18nClose = {$i18nClose};
    var i18nTableHtml = {$i18nTableHtml};

    var isSourceMode = false;
    editorBox.style.minHeight = '{$height}px';
    if (sourceBox) sourceBox.style.minHeight = '{$height}px';
    editorBox.innerHTML = textarea.value || '<p></p>';

    function updateStats() {
        if (!statsEl) return;
        var text = (editorBox.innerText || '').trim();
        var words = text ? text.split(/\s+/).length : 0;
        statsEl.textContent = words + ' ' + i18nWords + ' · ' + text.length + ' ' + i18nChars;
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
                val = prompt(i18nUrlPrompt, 'https://');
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
            var html = i18nTableHtml;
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
            var modalId = '{$this->id}_media_modal';
            var modalEl = document.getElementById(modalId);
            if (!modalEl) {
                modalEl = document.createElement('div');
                modalEl.id = modalId;
                modalEl.className = 'modal fade';
                modalEl.tabIndex = -1;
                modalEl.style.zIndex = '2065';
                modalEl.innerHTML =
                    '<div class="modal-dialog modal-xl modal-dialog-centered">' +
                        '<div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius:14px;">' +
                            '<div class="modal-header py-2 px-3 border-0" style="background:#0f172a;color:#fff;border-bottom:2px solid #bef264 !important;">' +
                                '<h6 class="modal-title mb-0"><i class="icon-image me-2" style="color:#bef264;"></i>' + i18nMediaTitle + '</h6>' +
                                '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="' + i18nClose + '"></button>' +
                            '</div>' +
                            '<div class="modal-body p-0" style="height:75vh;">' +
                                '<iframe src="{$mediaUrl}" style="width:100%;height:100%;border:0;display:block;"></iframe>' +
                            '</div>' +
                        '</div>' +
                    '</div>';
                document.body.appendChild(modalEl);
            }
            if (window.bootstrap && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });
    }

    window.{$safeJsId}_selectFile = function(url, name) {
        var modalEl = document.getElementById('{$this->id}_media_modal');
        if (modalEl && window.bootstrap && bootstrap.Modal) {
            var inst = bootstrap.Modal.getInstance(modalEl);
            if (inst) inst.hide();
        }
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
