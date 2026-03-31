@props(['name', 'image'])
<div class="form-group col-md-12">
    <div id="{{ $imagePreviewId }}" style="background-image: url({{ $image }})" {{ $attributes->merge(['class'=> 'image-preview']) }}>
        <label for="{{ $imageUploadId }}" id="{{ $imageLabelId }}">Choose File</label>
        <input type="file" name="{{ $name }}" id="{{ $imageUploadId }}" />
    </div>
</div>
