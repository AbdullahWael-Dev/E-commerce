<div class="account">
    <div class="container">
        <div class="acc">
            <h2>My Account</h2>
        </div>
        <div class="account-info">
            @if (Session::has('password_success'))
                <div class="alert alert-success" role="alert"> {{ Session::get('password_success') }}
                </div>
            @endif
            @if (Session::has('password_error'))
                <div class="alert alert-danger" role="alert"> {{ Session::get('password_error') }}
                </div>
            @endif
            <form wire:submit.prevent="updateprofile">
                <label for="f-name"> Name :</label>
                <br>
                <input type="text" id="f-name" wire:model="name" required>
                <br>
                <label for="l-name"> Last Name :</label>
                <br>
                <input type="text" id="l-name" wire:model="lname" >
                <br>
                <label for="email">E-mail :</label>
                <br>
                <input type="text" id="email" value="{{ $email }}" required>
                <br>
                <label for="pass">New password :</label>
                <br>
                <input type="password" id="pass" value="" wire:model="password">
                @error('password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
                <br>
                <label for="pass">confirm New password :</label>
                <br>
                <input type="password" id="pass" value="" wire:model="password_confirmation">
                @error('password_confirmation')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
                <br>
                <input type="submit" value="Save change">
            </form>
        </div>
    </div>
</div>
