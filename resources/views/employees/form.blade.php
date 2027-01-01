{{-- Reusable form fields for creating and editing employees --}}
{{--
    old() - Retains previously submitted values if validation fails
    @error - Checks whether a field has a validation error
    is-invalid - Applies Bootstrap's red invalid input styling
    $message - Displays Laravel's validation error message
--}}

<div class="form-group">
    <label for="name">Full Name *</label>

    <input type="text"
        class="form-control @error('name') is-invalid @enderror"
        id="name"
        name="name"
        value="{{ old('name', $employee->name ?? '') }}"
        maxlength="100"
        required>

    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


<div class="form-group">
    <label for="email">Email Address *</label>

    <input type="email"
        class="form-control @error('email') is-invalid @enderror"
        id="email"
        name="email"
        value="{{ old('email', $employee->email ?? '') }}"
        maxlength="255"
        required>

    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="department">Department *</label>

    <input type="text"
        class="form-control @error('department') is-invalid @enderror"
        id="department"
        name="department"
        value="{{ old('department', $employee->department ?? '') }}"
        maxlength="100"
        required>

    @error('department')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="phone">Phone Number</label>

    <input type="tel"
        class="form-control @error('phone') is-invalid @enderror"
        id="phone"
        name="phone"
        value="{{ old('phone', $employee->phone ?? '') }}"
        maxlength="20">

    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="employment_date">Employment Date *</label>

    <input type="date"
        class="form-control @error('employment_date') is-invalid @enderror"
        id="employment_date"
        name="employment_date"
        value="{{ old('employment_date', $employee->employment_date ?? '') }}"
        required>

    @error('employment_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>