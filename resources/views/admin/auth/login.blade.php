<div>
    <form action="{{ route('admin.login.submit') }}" method="post">
        @csrf
        <div>
            <img src="" alt="">
        </div>

        <div>
            <label for="username">Username</label>
            <input type="text" placeholder="Enter Username" name="username" required>

            <label for="password">Password</label>
            <input type="password" placeholder="Enter Password" name="password" required>

            @error('username')
                <p>{{ $message }}</p>
            @enderror

            <button type="submit">Login</button>
        </div>
    </form>
</div>
