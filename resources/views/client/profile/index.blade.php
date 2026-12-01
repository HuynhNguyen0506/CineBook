<h3>PROFILE</h3>
<form action="">
    <div>
        <label for="">
            <img src="{{$user -> avatar ? asset('storage/' . $user -> avatar) : asset('images/default.png')}}" height="50" alt="">
        </label>
        <input type="file">
    </div>
    <div>
        <label for="">Họ và Tên</label>
        <input type="text" name="" id="" value="{{$user -> name}}">
    </div>
    <div>
        <label for="">Tuổi</label>
        <input type="text" name="" id="" value="{{$user ->  age ?? ''}}">
    </div>
    <div>
        <label for="">Số điện thoại</label>
        <input type="text" name="" id="" value="{{$user ->  phone}}">
    </div>
    <div>
        <label for="">Email</label>
        <input type="text" name="" id="" value="{{$user -> email}}">
        <form action="" method="POST">
        @csrf
            
            <button type="submit">Xác minh email</button>
        </form>
    </div>
    <div>
        <label for="">Ngôn ngữ</label>
        <select name="" id="">
            <option value="">Tiếng Việt</option>
            <option value="">English</option>
        </select>
    </div>
    <div>
        <label for="">Thành phố</label>
        <select name="" id="">
            @foreach ($cities as $city)
            <option value="{{$city -> id}}" {{$user->city_id == $city->id ? 'selected' : ''}}>{{$city->name}}</option>
            @endforeach
        </select>
    </div>

</form>