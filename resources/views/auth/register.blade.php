<x-layout>
  <div class="auth-container">
    <form action="{{ route('register') }}" method="post" class="auth-form">
      @csrf
      <div class="auth-title">
        <h1>Let's get started</h1>
        <p>Please enter your information to create an account</p>
      </div>
      <div class="auth-fields">
        <div class="auth-field">
          <label for="name">Name</label>
          <input type="text" name="name" id="name" max="255" required placeholder="Enter your name...">
        </div>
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
        <button type="submit">Create account</button>
        <p>Already have an account yet? <a href="{{ route('login') }}">Sign in</a></p>
      </div>
    </form>
  </div>
</x-layout>