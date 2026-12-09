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
    <label for="name">Name</label>
    <input id="name" name="name" type="text" value="{{ old('name', $student->name) }}" maxlength="255" required>
    @error('name') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="field">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email', $student->email) }}" maxlength="255" required>
    @error('email') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="field">
    <label for="phone">Phone</label>
    <input id="phone" name="phone" type="tel" value="{{ old('phone', $student->phone) }}" maxlength="20" required>
    @error('phone') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="field">
    <label for="address">Address</label>
    <textarea id="address" name="address" maxlength="500">{{ old('address', $student->address) }}</textarea>
    @error('address') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="field">
    <label for="date_of_birth">Date of birth</label>
    <input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}">
    @error('date_of_birth') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="actions">
    <button class="button" type="submit">{{ $submitLabel }}</button>
    <a class="button secondary" href="{{ route('students.index') }}">Cancel</a>
</div>
