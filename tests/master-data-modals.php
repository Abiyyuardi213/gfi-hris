<?php
// Run: php tests/master-data-modals.php. Uses SQLite memory only.
require dirname(__DIR__).'/vendor/autoload.php';
$app=require dirname(__DIR__).'/bootstrap/app.php';$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:','session.driver'=>'array']);Illuminate\Support\Facades\DB::purge('sqlite');
foreach(['divisi'=>['kode_divisi','nama_divisi','deskripsi','status'],'jabatan'=>['kode_jabatan','nama_jabatan','divisi_id','gaji_per_hari','deskripsi','status'],'status_pegawai'=>['kode_status','nama_status','keterangan','is_aktif'],'shift_kerja'=>['kode_shift','nama_shift','jam_masuk','jam_keluar','status'],'activity_logs'=>['user_id','action','description','ip_address','user_agent']] as $name=>$fields){
 Illuminate\Support\Facades\Schema::create($name,function($t)use($fields,$name){$t->string('id')->primary();foreach($fields as $field)$t->string($field)->nullable();$t->timestamps();if($name==='shift_kerja')$t->softDeletes();});
}
function masterCheck($ok,$message){if(!$ok)throw new RuntimeException($message);echo 'PASS: '.$message.PHP_EOL;}
view()->share('errors',new Illuminate\Support\ViewErrorBag());
$role=new App\Models\Role(['role_name'=>'Super Admin','role_status'=>1]);$actor=new App\Models\User(['name'=>'Test Admin']);$actor->setRelation('role',$role);auth()->setUser($actor);
$cases=[
 ['divisi','DivisiController','Divisi',['nama_divisi'=>'Test Divisi','status'=>1]],
 ['jabatan','JabatanController','Jabatan',['nama_jabatan'=>'Test Jabatan','gaji_per_hari'=>120000,'status'=>1]],
 ['status-pegawai','StatusPegawaiController','StatusPegawai',['nama_status'=>'Kontrak','is_aktif'=>1]],
 ['shift-kerja','ShiftKerjaController','ShiftKerja',['nama_shift'=>'Malam','jam_masuk'=>'22:00','jam_keluar'=>'06:00','status'=>1]],
];
foreach($cases as [$route,$controllerName,$modelName,$data]){
 $controllerClass='App\\Http\\Controllers\\'.$controllerName;$controller=new $controllerClass();$model='App\\Models\\'.$modelName;
 if($route==='jabatan')$data['divisi_id']=App\Models\Divisi::firstOrFail()->id;
 $request=Illuminate\Http\Request::create('/admin/'.$route,'POST',$data);$request->headers->set('Accept','application/json');
 masterCheck($controller->store($request)->getStatusCode()===201,$route.' create saves via JSON');$record=$model::firstOrFail();
 $nameField=array_key_first($data);$data[$nameField]='Updated Name';$request=Illuminate\Http\Request::create('/admin/'.$route.'/'.$record->id,'POST',$data);$request->headers->set('Accept','application/json');
 masterCheck($controller->update($request,$record->id)->getStatusCode()===200&&$record->fresh()->$nameField==='Updated Name',$route.' edit persists changes');
 try{$controller->store(Illuminate\Http\Request::create('/','POST',[]));throw new RuntimeException('Empty form accepted');}catch(Illuminate\Validation\ValidationException $e){masterCheck(isset($e->errors()[$nameField]),$route.' validation rejects incomplete form');}
 $request=Illuminate\Http\Request::create('/admin/'.$route,'GET');$request->headers->set('X-Requested-With','XMLHttpRequest');$app->instance('request',$request);
 foreach(['create','edit','show']as $action){$view=$action==='create'?$controller->create():$controller->$action($record->id);$html=$view->render();masterCheck(!str_contains($html,'<!DOCTYPE')&&str_contains($html,$action==='show'?'Edit Data':'id="masterDataForm"'),$route.' '.$action.' renders modal content');}
 $html=$controller->index()->render();
 preg_match_all('/<button\b[^>]*data-target="#masterDataModal"[^>]*>/',$html,$buttons);
 masterCheck(count($buttons[0])===3,$route.' lists create/edit/detail buttons');
 foreach($buttons[0]as $button)masterCheck(str_contains($button,'master-modal-trigger')&&str_contains($button,'data-url='),$route.' button connects to modal loader');
 masterCheck(!str_contains($html,'href="'.route($route.'.create').'"'),$route.' create stays on index');
}
masterCheck(App\Models\ActivityLog::count()===2,'Divisi activity logging remains intact');
echo "All master module checks passed without changing application records.\n";
