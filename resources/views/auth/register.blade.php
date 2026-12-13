<x-layout>
  <div class="auth-container">
    <form action="{{ route('register') }}" method="post" class="auth-form">
      @csrf
      <div class="auth-title">
        <h1>Let's get started</h1>
        <p>Please enter your information to create an account</p>
      </div>
      <div class="auth-fields">
        <x-auth.field type="text" label="Full name" name="name" max="255" required placeholder="Enter your name..."></x-auth.field>
        <x-auth.field type="email" label="Email address" name="email" max="255" required placeholder="Enter your email..."></x-auth.field>
        <x-auth.field type="password" label="Password" name="password" max="255" required placeholder="************"></x-auth.field>
      </div>
      <div class="auth-actions">
        <button type="submit">Create account</button>
        <p>Already have an account yet? <a href="{{ route('login') }}">Sign in</a></p>
      </div>
    </form>
  </div>
</x-layout>