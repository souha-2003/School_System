<div class="card-body">

    <div class="form-group">
        <x-form.input type="text" id="name" name="name" :value="$classroom->name" placeholder="Classroom Name"
            label="Classroom Name" />
    </div>

    <div class="form-group mt-3">
        <label>Description</label>

        <textarea name="description" cols="30" rows="5" class="form-control">{{ old('description', $classroom->description) }}</textarea>

        @error('description')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group mt-3">
        <x-form.input type="number" id="capacity" name="capacity" :value="$classroom->capacity" placeholder="Capacity"
            label="Capacity" />
    </div>

</div>
