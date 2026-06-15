@csrf

<div class="form-grid">
    <div class="form-group">
        <label for="full_name">ФИО</label>
        <input id="full_name" type="text" name="full_name" value="{{ old('full_name', $user->full_name ?? '') }}">
        @error('full_name') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="phone">Телефон</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}">
        @error('phone') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="email">E-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}">
        @error('email') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="login">Логин</label>
        <input id="login" type="text" name="login" value="{{ old('login', $user->login ?? '') }}">
        @error('login') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="role">Роль</label>
        <select id="role" name="role">
            <option value="">Выберите роль</option>
            @foreach($roles as $role)
                <option value="{{ $role->value }}" @selected(old('role', isset($user) ? $user->role->value : '') === $role->value)>
                    {{ $role->label() }}
                </option>
            @endforeach
        </select>
        @error('role') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="password">Пароль</label>
        <input id="password" type="password" name="password">
        @isset($user)
            <small class="field-hint">Оставьте пустым, если пароль менять не нужно.</small>
        @endisset
        @error('password') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation">Повторите пароль</label>
        <input id="password_confirmation" type="password" name="password_confirmation">
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-inline">{{ $submitText }}</button>
    <a class="btn btn-secondary" href="{{ route('admin.users.index') }}">Отмена</a>
</div>
