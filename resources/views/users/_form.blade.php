
<div class="form-group">
    <label for="name">Full Name</label>
    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $user->name ?? '') }}"
        placeholder="Enter full name"
        required
    >
    @error('name') <small class="field-error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="email">Email Address</label>
    <input
        type="email"
        id="email"
        name="email"
        value="{{ old('email', $user->email ?? '') }}"
        placeholder="Enter email address"
        required
    >
    @error('email') <small class="field-error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="role_id">User Role</label>
    <select id="role_id" name="role_id" required
        @if(isset($user) && auth()->id() === $user->id) disabled @endif
    >
        <option value="">Select Role</option>

        @foreach($roles as $role)
            <option
                value="{{ $role->id }}"
                @selected(old('role_id', $user->role_id ?? '') == $role->id)
            >
                {{ ucfirst($role->name) }} — {{ $role->description }}
            </option>
        @endforeach
    </select>

    @if(isset($user) && auth()->id() === $user->id)
        <input type="hidden" name="role_id" value="{{ $user->role_id }}">
        <small class="field-note">You cannot change your own role.</small>
    @endif

    @error('role_id') <small class="field-error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="password">
        Password
        @if(isset($user))
            <span class="field-note">(Leave blank to keep current password)</span>
        @endif
    </label>

    <input
        type="password"
        id="password"
        name="password"
        placeholder="{{ isset($user) ? 'Enter new password if changing' : 'Minimum 8 characters' }}"
        @unless(isset($user)) required @endunless
        autocomplete="new-password"
    >

    @error('password') <small class="field-error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="password_confirmation">Confirm Password</label>
    <input
        type="password"
        id="password_confirmation"
        name="password_confirmation"
        placeholder="Re-enter password"
        @unless(isset($user)) required @endunless
        autocomplete="new-password"
    >
</div>
