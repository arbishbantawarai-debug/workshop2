@if ($errors->any())
    <div class="notice errors" role="alert">
        <strong>Please correct the following:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="field">
    <label for="name">Course name</label>
    <input id="name" name="name" type="text" value="{{ old('name', $course->name) }}" maxlength="255" required>
    @error('name') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="field">
    <label for="description">Description</label>
    <textarea id="description" name="description" maxlength="5000">{{ old('description', $course->description) }}</textarea>
    @error('description') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="field">
    <label for="duration">Duration (weeks)</label>
    <input id="duration" name="duration" type="number" min="1" max="520" value="{{ old('duration', $course->duration) }}" required>
    @error('duration') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="field">
    <label for="fee">Fee</label>
    <input id="fee" name="fee" type="number" min="0" max="99999999.99" step="0.01" value="{{ old('fee', $course->fee) }}" required>
    @error('fee') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="field">
    <label for="difficulty">Difficulty</label>
    <select id="difficulty" name="difficulty" required>
        <option value="">Select difficulty</option>
        @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
            <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty) === $difficulty)>{{ $difficulty }}</option>
        @endforeach
    </select>
    @error('difficulty') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="field">
    <input type="hidden" name="is_active" value="0">
    <label for="is_active">
        <input id="is_active" name="is_active" type="checkbox" value="1" @checked((bool) old('is_active', $course->is_active ?? true))>
        Currently offered
    </label>
    @error('is_active') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="actions">
    <button class="button" type="submit">{{ $submitLabel }}</button>
    <a class="button secondary" href="{{ route('courses.index') }}">Cancel</a>
</div>
