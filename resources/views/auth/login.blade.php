<x-layout>
  <div class="auth-container">
    <form action="{{ route('login') }}" method="post" class="auth-form">
      @csrf
      <div class="auth-title">
        <h1>Welcome back</h1>
        <p>Please enter your information to sign in</p>
      </div>
      <div class="auth-fields">
        <div class="auth-field">
          <label for="email">Email address</label>
          <input type="email" name="email" id="email" max="255" required placeholder="Enter your email...">
        </div>
        <div class="auth-field">
          <label for="password">Password</label>
          <input type="password" name="password" id="password" max="255" required placeholder="************">
        </div>
      </div>
      <div class="auth-actions">
        <button type="submit">Sign in</button>
        <p>Don't have an account yet? <a href="{{ route('register') }}">Sign up</a></p>
      </div>
    </form>
  </div>
</x-layout>