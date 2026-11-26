<div class="{{ $viewClass['form-group'] }}">
    <label for="{{ $id }}" class="{{ $viewClass['label'] }} col-form-label">{{ $label }}</label>
    <div class="{{ $viewClass['field'] }}">
        @include('admin::form.error')
        <div class="border rounded-2 bg-white overflow-hidden">
            <div id="{{ $id }}_toolbar" class="d-flex flex-wrap gap-1 p-2 bg-light border-bottom">
                <button type="button" class="btn btn-xs btn-outline-secondary" data-cmd="bold"><b>B</b></button>
                <button type="button" class="btn btn-xs btn-outline-secondary" data-cmd="italic"><i>I</i></button>
                <button type="button" class="btn btn-xs btn-outline-secondary" data-cmd="underline"><u>U</u></button>
                <button type="button" class="btn btn-xs btn-outline-secondary" data-cmd="formatBlock" data-val="<h2>">H2</button>
                <button type="button" class="btn btn-xs btn-outline-secondary" data-cmd="formatBlock" data-val="<h3>">H3</button>
                <button type="button" class="btn btn-xs btn-outline-secondary" data-cmd="insertUnorderedList"><i class="icon-list-ul"></i></button>
                <button type="button" class="btn btn-xs btn-outline-secondary" data-cmd="insertOrderedList"><i class="icon-list-ol"></i></button>
                <button type="button" class="btn btn-xs btn-outline-secondary" data-cmd="createLink"><i class="icon-link"></i></button>
                <button type="button" class="btn btn-xs btn-outline-secondary" data-media-btn="1"><i class="icon-image"></i></button>
                <button type="button" class="btn btn-xs btn-outline-secondary" data-cmd="removeFormat"><i class="icon-eraser"></i></button>
            </div>
            <div id="{{ $id }}_tiptap" class="p-3" contenteditable="true" style="outline: none; overflow-y: auto;"></div>
        </div>
        <textarea id="{{ $id }}" name="{{ $name }}" class="d-none">{!! old($column, $value) !!}</textarea>
        @include('admin::form.help-block')
    </div>
</div>
