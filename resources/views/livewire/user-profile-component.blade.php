<div class="account">
    <div class="container">
        <div class="acc">
            <h2>My Account</h2>
        </div>
        <div class="account-info">
            <label for="f-name" > First Name :</label>
            <br>
            <input type="text" id="f-name" value="{{ $user->name }}" disabled>
            <br>
            <label for="l-name" > Last Name :</label>
            <br>
            <input type="text" id="l-name" value="{{ $user->profile->lastname }}" disabled>
            <br>
            <label for="email">E-mail :</label>
            <br>
            <input type="text" id="email" value="{{ $user->email }}" disabled>
            <br>
            <a href="{{ route('user.editprofile') }}"><button>Edit information</button></a>
        </div>
    </div>
</div>
