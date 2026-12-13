<x-layout>
  <div class="auth-container">
    <form action="{{ route('login') }}" method="post" class="auth-form">
      @csrf
      <div class="auth-title">
        <h1>Welcome back</h1>
        <p>Please enter your information to sign in</p>
      </div>
      <div class="auth-fields">
        <x-auth.field type="email" label="Email address" name="email" max="255" required placeholder="Enter your email..."></x-auth.field>
        <x-auth.field type="password" label="Password" name="password" max="255" required placeholder="************"></x-auth.field>
      </div>
      <div class="auth-actions">
        <button type="submit">Sign in</button>
        <p>Don't have an account yet? <a href="{{ route('register') }}">Sign up</a></p>
      </div>
    </form>
  </div>
</x-layout>