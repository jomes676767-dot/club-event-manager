@php($company = $company ?? null)

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" value="{{ old('name', $company?->name) }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $company?->email) }}"
               class="form-control @error('email') is-invalid @enderror" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Address</label>
        <input type="text" name="address" value="{{ old('address', $company?->address) }}"
               class="form-control @error('address') is-invalid @enderror">
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Website</label>
        <input type="url" name="website" value="{{ old('website', $company?->website) }}"
               placeholder="https://example.com"
               class="form-control @error('website') is-invalid @enderror">
        @error('website')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>