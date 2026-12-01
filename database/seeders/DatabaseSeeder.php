<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;use App\Models\{User,Movie,Cinema,Screen,Seat,Showtime};use Illuminate\Support\Str;use Illuminate\Support\Facades\Hash;use Illuminate\Support\Carbon;
class DatabaseSeeder extends Seeder {public function run():void{
User::firstOrCreate(['email'=>'admin@cinebook.test'],['name'=>'Administrator','password'=>Hash::make('Admin@12345'),'role'=>'admin']);User::firstOrCreate(['email'=>'customer@cinebook.test'],['name'=>'Khách hàng mẫu','password'=>Hash::make('User@12345'),'role'=>'customer']);
$films=[['Hành Trình Cuối Cùng','Phiêu lưu','Một hành trình đầy bất ngờ bắt đầu khi nhóm bạn tìm thấy bí mật bị lãng quên.'],['Thành Phố Ánh Sao','Tình cảm','Câu chuyện về những lựa chọn và ước mơ giữa thành phố rực rỡ.'],['Biệt Đội Bí Ẩn','Hành động','Một đội đặc nhiệm giải mã những manh mối bí ẩn.']];foreach($films as [$title,$genre,$desc])Movie::firstOrCreate(['slug'=>Str::slug($title)],['title'=>$title,'genre'=>$genre,'description'=>$desc,'duration'=>120,'release_date'=>now()->toDateString(),'status'=>'showing','tags'=>[$genre]]);
$cinema=Cinema::firstOrCreate(['name'=>'CineBook Quận 1'],['address'=>'123 Đường Điện Biên Phủ','city'=>'TP. Hồ Chí Minh']);$screen=Screen::firstOrCreate(['cinema_id'=>$cinema->id,'name'=>'Phòng 1'],['capacity'=>40]);if($screen->seats()->count()==0){foreach(range(0,3) as $ri){$row=chr(65+$ri);foreach(range(1,10) as $n)$screen->seats()->create(['row_label'=>$row,'seat_number'=>$n,'type'=>$ri===3?'vip':'standard']);}}
if(Showtime::count()==0){foreach(Movie::all() as $i=>$movie)Showtime::create(['movie_id'=>$movie->id,'screen_id'=>$screen->id,'starts_at'=>Carbon::now()->addDays(1)->setTime(14+$i,0),'base_price'=>90000]);}
}}
