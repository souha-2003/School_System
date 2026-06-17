<div class="card-body">

    <div class="form-group">
        <x-form.input type="text" id="name" name="name" :value="$teacher->name" placeholder="Teacher Name"
            label="Teacher Name" />
    </div>

    <div class="form-group mt-3">
        <x-form.input type="email" id="email" name="email" :value="$teacher->email" placeholder="Email" label="Email" />
    </div>

    <div class="form-group mt-3">
        <x-form.input type="text" id="phone" name="phone" :value="$teacher->phone" placeholder="Phone"
            label="Phone" />
    </div>

    <div class="form-group mt-3">
        <x-form.input type="text" id="specialization" name="specialization" :value="$teacher->specialization"
            placeholder="Specialization" label="Specialization" />
    </div>

    <div class="form-group mt-3">
        <label>Classroom</label>

        <select name="classroom_id" class="form-control">
            <option value="">Select Classroom</option>

            @foreach ($classrooms as $classroom)
                <option value="{{ $classroom->id }}"
                    {{ old('classroom_id', $teacher->classroom_id) == $classroom->id ? 'selected' : '' }}>
                    {{ $classroom->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>
