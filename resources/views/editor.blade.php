<style>
    .tiptap-wrapper {
        border: 1px solid var(--la-border-strong, #cbd5e1);
        border-radius: var(--la-radius-md, 8px);
        background: var(--la-surface, #ffffff);
        overflow: hidden;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .tiptap-wrapper:focus-within {
        border-color: var(--la-primary-active, #84cc16);
        box-shadow: 0 0 0 3px var(--la-focus-ring, rgba(132, 204, 22, 0.15));
    }
    .tiptap-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        padding: 8px 10px;
        background: var(--la-surface-subtle, #f8fafc);
        border-bottom: 1px solid var(--la-border, #e2e8f0);
    }
    .tiptap-toolbar .tiptap-btn {
        min-width: 34px;
        height: 32px;
        padding: 0 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 600;
        color: var(--la-text-secondary, #334155);
        background: var(--la-surface, #ffffff);
        border: 1px solid var(--la-border-strong, #cbd5e1);
        border-radius: var(--la-radius-sm, 6px);
        cursor: pointer;
        transition: background-color 0.12s ease, border-color 0.12s ease, color 0.12s ease;
    }
    .tiptap-toolbar .tiptap-btn:hover {
        background: var(--la-surface-hover, #f1f5f9);
        border-color: var(--la-text-muted, #94a3b8);
        color: var(--la-text-strong, #0f172a);
    }
    .tiptap-toolbar .tiptap-btn.active {
        background: var(--la-ink-inverse, #0f172a);
        border-color: var(--la-ink-inverse, #0f172a);
        color: var(--la-primary, #bef264);
    }
    .tiptap-toolbar .tiptap-select {
        height: 32px;
        padding: 0 24px 0 8px;
        font-size: 13px;
        border-radius: var(--la-radius-sm, 6px);
        border-color: var(--la-border-strong, #cbd5e1);
        background-color: var(--la-surface, #ffffff);
        color: var(--la-text-secondary, #334155);
        width: auto;
    }
    .tiptap-toolbar .tiptap-sep {
        width: 1px;
        height: 22px;
        background: var(--la-border-strong, #cbd5e1);
        margin: 0 2px;
    }
    .tiptap-content {
        padding: 14px 16px;
        outline: none;
        overflow-y: auto;
        font-size: 14px;
        line-height: 1.65;
        color: var(--la-text, #0f172a);
        background: var(--la-surface, #ffffff);
    }
    .tiptap-content blockquote {
        border-left: 3px solid var(--la-primary-active, #84cc16);
        padding-left: 12px;
        margin: 0.75rem 0;
        color: var(--la-text-muted, #475569);
    }
    .tiptap-content pre {
        background: var(--la-console-bg, #0f172a);
        color: var(--la-console-text, #e2e8f0);
        border: 1px solid var(--la-console-border, #1e293b);
        padding: 10px 12px;
        border-radius: var(--la-radius-sm, 6px);
        font-size: 13px;
        overflow-x: auto;
    }
    .tiptap-content img {
        max-width: 100%;
        height: auto;
        border-radius: var(--la-radius-sm, 6px);
    }
    .tiptap-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 0.75rem 0;
    }
    .tiptap-content table td, .tiptap-content table th {
        border: 1px solid var(--la-border-strong, #cbd5e1);
        padding: 6px 10px;
    }
    .tiptap-source {
        width: 100%;
        border: 0;
        padding: 14px 16px;
        font-family: var(--la-font-mono, Consolas, Monaco, monospace);
        font-size: 13px;
        line-height: 1.5;
        background: var(--la-console-bg, #0f172a);
        color: var(--la-console-text, #e2e8f0);
        resize: vertical;
        outline: none;
    }
    .tiptap-statusbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 5px 12px;
        background: var(--la-surface-subtle, #f8fafc);
        border-top: 1px solid var(--la-border, #e2e8f0);
        font-size: 12px;
        color: var(--la-text-muted, #64748b);
    }
</style>

<div class="{{ $viewClass['form-group'] }}">
    <label for="{{ $id }}" class="{{ $viewClass['label'] }} col-form-label">{{ $label }}</label>
    <div class="{{ $viewClass['field'] }}">
        @include('admin::form.error')
        <div class="tiptap-wrapper">
            <div id="{{ $id }}_toolbar" class="tiptap-toolbar">
                <button type="button" class="tiptap-btn" data-cmd="undo" title="{{ trans('lavero-admin-tiptap::tiptap.undo') }}"><i class="icon-undo"></i></button>
                <button type="button" class="tiptap-btn" data-cmd="redo" title="{{ trans('lavero-admin-tiptap::tiptap.redo') }}"><i class="icon-redo"></i></button>
                <span class="tiptap-sep"></span>

                <select class="form-select form-select-sm tiptap-select" data-block-select title="{{ trans('lavero-admin-tiptap::tiptap.text_style') }}">
                    <option value="<p>">{{ trans('lavero-admin-tiptap::tiptap.paragraph') }}</option>
                    <option value="<h1>">{{ trans('lavero-admin-tiptap::tiptap.heading_1') }}</option>
                    <option value="<h2>">{{ trans('lavero-admin-tiptap::tiptap.heading_2') }}</option>
                    <option value="<h3>">{{ trans('lavero-admin-tiptap::tiptap.heading_3') }}</option>
                    <option value="<h4>">{{ trans('lavero-admin-tiptap::tiptap.heading_4') }}</option>
                    <option value="<blockquote>">{{ trans('lavero-admin-tiptap::tiptap.quote') }}</option>
                    <option value="<pre>">{{ trans('lavero-admin-tiptap::tiptap.code_block') }}</option>
                </select>
                <span class="tiptap-sep"></span>

                <button type="button" class="tiptap-btn" data-cmd="bold" data-state="bold" title="{{ trans('lavero-admin-tiptap::tiptap.bold') }}"><b>B</b></button>
                <button type="button" class="tiptap-btn" data-cmd="italic" data-state="italic" title="{{ trans('lavero-admin-tiptap::tiptap.italic') }}"><i>I</i></button>
                <button type="button" class="tiptap-btn" data-cmd="underline" data-state="underline" title="{{ trans('lavero-admin-tiptap::tiptap.underline') }}"><u>U</u></button>
                <button type="button" class="tiptap-btn" data-cmd="strikeThrough" data-state="strikeThrough" title="{{ trans('lavero-admin-tiptap::tiptap.strikethrough') }}"><s>S</s></button>
                <button type="button" class="tiptap-btn" data-inline-code title="{{ trans('lavero-admin-tiptap::tiptap.inline_code') }}"><code>&lt;/&gt;</code></button>
                <input type="color" class="tiptap-btn p-1" style="width: 34px;" data-color-picker title="{{ trans('lavero-admin-tiptap::tiptap.text_color') }}" value="#0f172a">
                <span class="tiptap-sep"></span>

                <button type="button" class="tiptap-btn" data-cmd="justifyLeft" data-state="justifyLeft" title="{{ trans('lavero-admin-tiptap::tiptap.align_left') }}"><i class="icon-align-left"></i></button>
                <button type="button" class="tiptap-btn" data-cmd="justifyCenter" data-state="justifyCenter" title="{{ trans('lavero-admin-tiptap::tiptap.align_center') }}"><i class="icon-align-center"></i></button>
                <button type="button" class="tiptap-btn" data-cmd="justifyRight" data-state="justifyRight" title="{{ trans('lavero-admin-tiptap::tiptap.align_right') }}"><i class="icon-align-right"></i></button>
                <span class="tiptap-sep"></span>

                <button type="button" class="tiptap-btn" data-cmd="insertUnorderedList" data-state="insertUnorderedList" title="{{ trans('lavero-admin-tiptap::tiptap.bullet_list') }}"><i class="icon-list-ul"></i></button>
                <button type="button" class="tiptap-btn" data-cmd="insertOrderedList" data-state="insertOrderedList" title="{{ trans('lavero-admin-tiptap::tiptap.numbered_list') }}"><i class="icon-list-ol"></i></button>
                <button type="button" class="tiptap-btn" data-cmd="insertHorizontalRule" title="{{ trans('lavero-admin-tiptap::tiptap.divider') }}">—</button>
                <button type="button" class="tiptap-btn" data-insert-table title="{{ trans('lavero-admin-tiptap::tiptap.insert_table') }}"><i class="icon-table"></i></button>
                <span class="tiptap-sep"></span>

                <button type="button" class="tiptap-btn" data-cmd="createLink" title="{{ trans('lavero-admin-tiptap::tiptap.insert_link') }}"><i class="icon-link"></i></button>
                <button type="button" class="tiptap-btn" data-cmd="unlink" title="{{ trans('lavero-admin-tiptap::tiptap.remove_link') }}"><i class="icon-unlink"></i></button>
                <button type="button" class="tiptap-btn" data-media-btn="1" title="{{ trans('lavero-admin-tiptap::tiptap.insert_media') }}"><i class="icon-image"></i></button>
                <button type="button" class="tiptap-btn" data-cmd="removeFormat" title="{{ trans('lavero-admin-tiptap::tiptap.clear_formatting') }}"><i class="icon-eraser"></i></button>
                <span class="tiptap-sep"></span>

                <button type="button" class="tiptap-btn ms-auto" data-toggle-source title="{{ trans('lavero-admin-tiptap::tiptap.html_source') }}">{{ trans('lavero-admin-tiptap::tiptap.html_button') }}</button>
            </div>

            <div id="{{ $id }}_tiptap" class="tiptap-content" contenteditable="true"></div>
            <textarea id="{{ $id }}_source" class="tiptap-source d-none"></textarea>

            <div class="tiptap-statusbar">
                <span>{{ trans('lavero-admin-tiptap::tiptap.status_title') }}</span>
                <span id="{{ $id }}_stats">0 {{ trans('lavero-admin-tiptap::tiptap.words') }} · 0 {{ trans('lavero-admin-tiptap::tiptap.chars') }}</span>
            </div>
        </div>
        <textarea id="{{ $id }}" name="{{ $name }}" class="d-none">{!! old($column, $value) !!}</textarea>
        @include('admin::form.help-block')
    </div>
</div>
