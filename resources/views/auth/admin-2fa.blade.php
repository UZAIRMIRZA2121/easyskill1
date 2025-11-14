<form method="POST" action="{{ route('admin.2fa.confirm') }}">
    @csrf
    <label for="code">Enter 2FA Code</label>
    <input type="text" name="code" required>
    <button type="submit">Verify</button>
</form>
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
