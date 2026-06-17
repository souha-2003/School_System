<div class="card-body">

    <div class="form-group">
        <x-form.input type="text" id="name" name="name" :value="$student->name" label="Student Name"
            placeholder="Student Name" />
    </div>

    <div class="form-group mt-3">
        <x-form.input type="email" id="email" name="email" :value="$student->email" label="Email" placeholder="Email" />
    </div>

    <div class="form-group mt-3">
        <x-form.input type="date" id="birth_date" name="birth_date" :value="$student->birth_date" label="Birth Date" />
    </div>

    <div class="form-group mt-3">
        <x-form.input type="text" id="phone" name="phone" :value="$student->phone" label="Phone"
            placeholder="Phone" />
    </div>

    <div class="form-group mt-3">
        <label>Classroom</label>

        <select name="classroom_id" class="form-control">
            <option value="">Select Classroom</option>

            @foreach ($classrooms as $classroom)
                <option value="{{ $classroom->id }}"
                    {{ old('classroom_id', $student->classroom_id) == $classroom->id ? 'selected' : '' }}>
                    {{ $classroom->name }}
                </option>
            @endforeach
        </select>
    </div>

</div>
