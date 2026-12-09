<x-layout>
  <form action="{{ route('register') }}" method="post">
    @csrf
    <div class="field">
      <label for="name">Name</label>
      <input type="text" name="name" id="name" max="255" required>
    </div>
    <div class="field">
      <label for="email">Email</label>
      <input type="email" name="email" id="email" max="255" required>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input type="password" name="password" id="password" max="255" required>
    </div>
    <div class="actions">
      <button type="submit">Sign in</button>
    </div>
  </form>
</x-layout>
