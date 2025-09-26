@extends('admin_layouts.maindashboard')
@section('content')
<style>
    #betignaw_wist{
        display: none;
    }
    #ye_temarkibet_betekristan_sim{
        display: none;
    }
    #yetemark_course{
        display: none;
    }
    #am{
       display: none;
    }

    #ye_nesaha_abat{
        display: none;
    }
    #ye_nesaha_abt_sim{
        display:none;
        }
        #betignaw_wist_alachu{
        display:none;
        }
        #yetemark_course_yetignaw_new{
        display:none;
        }
        #ye_temarkibet_betekristan_sim_in{
        display:none;
        }




</style>
<div class="content-wrapper text-sm" style="min-height: 1345.6px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>ተማሪዎች</h1>
          </div>

        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->

          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-8">
            <!-- general form elements disabled -->
            <div class="card   bg-white">
              <div class="card-header">
                <ul class="nav nav-tabs align-items-end card-header-tabs w-100">
                  <li class="nav-item">
                    <a class="nav-link active" href="javascript:void();"><i class="fa fa-plus mr-2"></i>Add Students</a>
                  </li>
                    <li class="nav-item border-none">
                    <a class="nav-link" href="{{ route('students.index') }}"><i class="fa fa-list mr-2"></i>All Studentss</a>
                  </li>
                </ul>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="col-sm-6">
                    <div class="form-group">
                        <label for="lanaguage">Language</label><br>
                          <input  type="radio" id="Oromo" checked name="Language" value="Oromo">
                          <label for="Oromo">Afaan Oromoo</label> &nbsp;
                          <input type="radio" id="amaharic" name="Language" value="Amaharic">
                          <label for="Amaharic">አማርኛ</label>
                      @error('lanaguage')
                      <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                <div id="or">
                        <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row ">
                            <div class="col">

                            </div>
                            <div class="col">
                                <h1 class="text-center"  style="font-size: 20px; background:rgb(12, 85, 15); color:white; border-radius:1rem;">Galmee Baratootaa Haaraa</h1>
                            </div>

                            <div class="col"></div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="gibi">yetegnaw gibi gubaye</label><br>
                                <select name="gibi" class="form-control">
                                    <option value="" selected>Select (Miretu) </option>
                                     <option value="harambee">Harambee</option>
                                     <option value="harambee">Harambee</option>
                                </select>
                                <br><br>
                                @error('gibi')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="bach">Bach:</label><br>
                                    <select class="form-control" name="bach" id="bach">
                                      <option value="Amahric">አማርኛ</option>
                                      <option value="Oromic">Afaan Oromoo</option>
                                    </select>
                                    <br><br>
                                    @error('bach')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="image">Suraa</label>
                                <input type="file"
                                class="form-control border" name="image"
                                placeholder="image">
                                @error('image')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                                </div>
                            <div class="col-sm-6">
                            <div class="form-group">
                                <label for="first_name">Maqaa Duraa</label>
                                <input type="text" class="form-control form-control-Students border" name="first_name" required>
                                @error('first_name')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            </div>
                            <div class="col-sm-6">
                            <div class="form-group">
                                <label for="middle_name"> Maqaa Abbaa</label>
                                <input type="text" class="form-control form-control-Students border" name="middle_name" required>
                                @error('middle_name')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            </div>
                            <div class="col-sm-6">
                            <div class="form-group">
                                <label for="last_name"> Maqaa Akakayuu</label>
                                <input type="text" class="form-control form-control-Students border" name="last_name" required>
                                @error('last_name')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="temeraki_neh"> Bartaa ebbifamtu</label><br>
                                      <input type="radio"  name="temeraki" value="eyyye">
                                      <label>Awo</label> &nbsp;
                                      <input type="radio"  name="temeraki" value="lakii">
                                      <label>aydelhum</label>
                                @error('yetemirt_derega')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="salaa"> Salaa</label><br>
                                      <input type="radio" id="Dhiraa" name="tsota" value="Dhiraa">
                                      <label for="Dhiraa">Dhiraa</label> &nbsp;
                                      <input type="radio" id="Dubaraa" name="tsota" value="Dubaraa">
                                      <label for="Diploma">Dubaraa</label>
                                @error('yetemirt_derega')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <!-- text input -->
                                <div class="form-group">
                                <label for="kirstina"><span style="color:red">*</span> Maqaa Kirstina</label>
                                <input type="text" class="form-control form-control-Students border" name="kirstina">
                                @error('kirstina')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                                </div>
                                <div class="col-sm-6">
                                <div class="form-group">
                                <label for="birth_place"> Iddoo Dhaloota</label>
                                <input type="text" class="form-control form-control-Students border" name="birth_place">
                                @error('birth_place')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="city"> Magaala itti dhalatee</label>
                                <input type="text" class="form-control form-control-Students border" name="city">
                                @error('city')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="wereda">Aanaa</label>
                                <input type="text" class="form-control form-control-Students border" name="wereda">
                                @error('wereda')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="mother_language">Afaan Dhaloota</label>
                                <input type="text" class="form-control form-control-Students border" name="mother_language">
                                @error('mother_language')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="other_language"> Afaan Dandessu Kan Birra</label>
                                <input type="text" class="form-control form-control-Students border" name="other_language">
                                @error('other_language')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="univeristy"> Univertisty Itti Barattuu</label>
                                <input type="text" class="form-control form-control-Students border" name="univeristy" required>
                                @error('univeristy')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="department"> Dipartimentii </label>
                                <input type="text" class="form-control form-control-Students border" name="department" required>
                                @error('department')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="program">Programii</label><br>
                                      <input type="radio" id="ken" name="program" value="Guyyaa">
                                      <label for="ken">Guyyaa</label> &nbsp;
                                      <input type="radio" id="mata" name="program" value="Galgalaa">
                                      <label for="mata">Galgalaa</label>
                                      <input type="radio" id="weekend" name="program" value="Torrbee">
                                      <label for="weekend">Torrbee</label><br>
                                @error('program')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="yetemirt_derega"> Sadarkaa Barnoota</label><br>
                                      <input type="radio" id="Degree" name="yetemirt_derega" value="Degree">
                                      <label for="Degree">Degree</label> &nbsp;
                                      <input type="radio" id="Diploma" name="yetemirt_derega" value="Diploma">
                                      <label for="Diploma">Diploma</label>
                                @error('yetemirt_derega')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="tesatfo_alchu"> Kana Dura Mana Sanbaatarra Hirmaacha Turte </label><br>
                                      <input type="radio" id="awo" name="tesatfo_alchu" value="eyyee">
                                      <label for="awo">Eyyee</label> &nbsp;
                                      <input type="radio" id="yeleginim" name="tesatfo_alchu" value="Lakki">
                                      <label for="yeleginim">Lakki</label><br>
                                @error('tesatfo_alchu')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6 " id="betignaw_wist">
                                <div class="form-group">
                                <label for="betignaw_wist_tesatefachu"> Kutaa  Maalii Keessatti Hirmaachaa Turtee </label>
                                <input type="text" class="form-control form-control-Students border" name="betignaw_wist_tesatefachu">
                                @error('betignaw_wist_tesatefachu')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6" id="yetemark_course">
                                <div class="form-group">
                                <label for="yetemark_course"> Korsiwan Baratee Ibsi</label>
                                <input type="text" class="form-control form-control-Students border" name="yetemark_course">
                                @error('yetemark_course')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6" id="ye_temarkibet_betekristan_sim">
                                <div class="form-group">
                                <label for="ye_temarkibet_betekristan_sim"> Mana Kiristinaa Barnoota Sanbataa Irratti  Baratee</label>
                                <input type="text" class="form-control form-control-Students border" name="ye_temarkibet_betekristan_sim">
                                @error('ye_temarkibet_betekristan_sim')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="phone"> Lakka Bilbilaa</label>
                                <input type="text" class="form-control form-control-Students border" name="phone" required>
                                @error('phone')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="facebook"> Feesbuuki</label>
                                <input type="text" class="form-control form-control-Students border" name="facebook">
                                @error('facebook')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="email"> imeelii</label>
                                <input type="email" class="form-control form-control-Students border" name="email">
                                @error('email')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="ye_chiger_gize_tetari"> yeroo rakko kan wamamuu</label>
                                <input type="text" class="form-control form-control-Students border" name="ye_chiger_gize_tetari">
                                @error('ye_chiger_gize_tetari')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="ye_chiger_gize_phone"> yeroo rakko kan wamamuu bilbilaa isaa</label>
                                <input type="text" class="form-control form-control-Students border" name="ye_chiger_gize_phone">
                                @error('ye_chiger_gize_phone')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label  for="ye_nesaha_abat_ale">Abbaa Gaabbii  Qabdaa</label><br>
                                      <input type="radio" id="eyyee_qabaa" name="ye_nesaha_abat_ale" value="eyyee">
                                      <label for="">Eyyee</label> &nbsp;
                                      <input type="radio" id="lakki_hin_qabu" name="ye_nesaha_abat_ale" value="Lakki">
                                      <label for="">Lakki</label><br>
                                @error('ye_nesaha_abat_ale')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6" id="ye_nesaha_abat">
                                <div class="form-group">
                                <label for="ye_nesaha_abat_sim"> Abbaa Gaabbii Maqaa isaani </label>
                                <select class="form-control" name="ye_nesaha_abat_sim" id="bach">
                                    <option value="" selected>Select (Filadhaa) </option>
                                    @foreach ($nesaha as $n )
                                     <option value="{{ $n->name }}">{{ $n->name }}</option>
                                    @endforeach
                                </select>
                                <br><br>

                                @error('ye_nesaha_abat_sim')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="ye_sefer_new_ahu_yemitnorew"> Gandii Attii Jiraatu</label>
                                <input type="text" class="form-control form-control-Students border" name="ye_sefer_new_ahu_yemitnorew">
                                @error('ye_sefer_new_ahu_yemitnorew')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="kihenet_alot"> Lubuummaa yoo qabatan</label>
                                <input type="text" class="form-control form-control-Students border" name="kihenet_alot">
                                @error('kihenet_alot')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                <label for="sintegna_amat"> Waggaa Meqaaffa Barataa </label>
                                <input type="text" class="form-control form-control-Students border" name="sintegna_amat">
                                @error('sintegna_amat')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn bg-primary">Barataa Itti Dabalii</button>
                            </div>
                        </form>
                </div>
                <div id="am">
                    <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row ">
                        <div class="col">

                        </div>
                        <div class="col">
                            <h1 class="text-center"  style="font-size: 20px; background:rgb(12, 85, 15); color:white; border-radius:1rem;">ወደ ገቢ ጉባኤያት የሚገቡ አዳዲስ ተማሪዎች መረጃ መያዣ ቅጽ</h1>
                        </div>

                        <div class="col"></div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="gibi">yetegnaw gibi gubaye</label><br>
                            <select name="gibi" class="form-control">
                                <option value="" selected>Select (Miretu) </option>
                                 <option value="harambee">Harambee</option>
                                 <option value="harambee">Harambee</option>
                            </select>
                            <br><br>
                            @error('gibi')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="bach">ባች:</label><br>
                                <select class="form-control" name="bach" id="bach">
                                  <option value="Amahric">አማርኛ</option>
                                  <option value="Oromic">Afaan Oromoo</option>
                                </select>
                                <br><br>
                                @error('bach')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="image">ፎቶ</label>
                            <input type="file"
                            class="form-control border" name="image"
                            placeholder="image">
                            @error('image')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                            </div>
                        <div class="col-sm-6">
                        <div class="form-group">
                            <label for="first_name"> ስም</label>
                            <input type="text" class="form-control form-control-Students border" name="first_name" required>
                            @error('first_name')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        </div>
                        <div class="col-sm-6">
                        <div class="form-group">
                            <label for="middle_name"> የአባት ስም</label>
                            <input type="text" class="form-control form-control-Students border" name="middle_name" required>
                            @error('middle_name')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        </div>
                        <div class="col-sm-6">
                        <div class="form-group">
                            <label for="last_name"> የአያት ስም</label>
                            <input type="text" class="form-control form-control-Students border" name="last_name" required>
                            @error('last_name')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="temeraki_neh"> temeraki nehe</label><br>
                                  <input type="radio"  name="temeraki" value="awo">
                                  <label>Awo</label> &nbsp;
                                  <input type="radio"  name="temeraki" value="aydelm">
                                  <label>aydelhum</label>
                            @error('yetemirt_derega')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="salaa"> ጾታ</label><br>
                                  <input type="radio" id="male" name="tsota" value="ወንድ">
                                  <label for="Dhiraa">ወንድ</label> &nbsp;
                                  <input type="radio" id="Dubaraa" name="tsota" value="ሴት">
                                  <label for="Diploma">ሴት</label>
                            @error('yetemirt_derega')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <!-- text input -->
                            <div class="form-group">
                            <label for="kirstina"><span style="color:red">*</span> የክርስትና ስም</label>
                            <input type="text" class="form-control form-control-Students border" name="kirstina">
                            @error('kirstina')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                            </div>
                            <div class="col-sm-6">
                            <div class="form-group">
                            <label for="birth_place"> የመጡበት ክልል</label>
                            <input type="text" class="form-control form-control-Students border" name="birth_place">
                            @error('birth_place')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="city"> ከተማ</label>
                            <input type="text" class="form-control form-control-Students border" name="city">
                            @error('city')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="wereda">ወረዳ</label>
                            <input type="text" class="form-control form-control-Students border" name="wereda">
                            @error('wereda')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="mother_language"> የአፍ መፍቻ ቋንቋ</label>
                            <input type="text" class="form-control form-control-Students border" name="mother_language">
                            @error('mother_language')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="other_language"> ተጨማሪ የሚችሉዋቸው ቋንቋ </label>
                            <input type="text" class="form-control form-control-Students border" name="other_language">
                            @error('other_language')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="univeristy">ኮሌጅ</label>
                            <input type="text" class="form-control form-control-Students border" name="univeristy" required>
                            @error('univeristy')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="department"> ዲፓርትመንት</label>
                            <input type="text" class="form-control form-control-Students border" name="department" required>
                            @error('department')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="program"> የሚማሩበት ጊዜ </label><br>
                                  <input type="radio" id="ken" name="program" value="መደበኛ">
                                  <label for="ken">መደበኛ</label> &nbsp;
                                  <input type="radio" id="mata" name="program" value="የማታ">
                                  <label for="mata">የማታ</label>
                                  <input type="radio" id="weekend" name="program" value="ዊኬንድ">
                                  <label for="weekend">ዊኬንድ </label><br>
                            @error('program')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="yetemirt_derega"> የትምህርት ደረጃ</label><br>
                                  <input type="radio" id="Degree" name="yetemirt_derega" value="ድግሪ">
                                  <label for="Degree">ድግሪ</label> &nbsp;
                                  <input type="radio" id="Diploma" name="yetemirt_derega" value="ዲፕሎማ">
                                  <label for="Diploma">ዲፕሎማ</label>
                            @error('yetemirt_derega')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>

                        <div class="col-sm-6">
                           <div class="form-group">
                                <label for="tesatfo_alchu"> ተሣትፎ አላችሁ</label><br>
                                  <input type="radio" id="aw_tesatfo_alegn" name="tesatfo_alchu" value="አዎ">
                                  <label for="awo">አዎ</label> &nbsp;
                                  <input type="radio" id="ayi_tesatfo_yeleginim" name="tesatfo_alchu" value="የለኝም">
                                  <label for="yeleginim">የለኝም</label><br>
                            @error('tesatfo_alchu')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6 " id="betignaw_wist_alachu">
                            <div class="form-group">
                            <label for="betignaw_wist_tesatefachu"> በምን ክፍል ውስጥ</label>
                            <input type="text" class="form-control form-control-Students border" name="betignaw_wist_tesatefachu">
                            @error('betignaw_wist_tesatefachu')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6" id="yetemark_course_yetignaw_new">
                            <div class="form-group">
                            <label for="yetemark_course"> የተማርከው ኮርስ ምንድነው</label>
                            <input type="text" class="form-control form-control-Students border" name="yetemark_course">
                            @error('yetemark_course')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6" id="ye_temarkibet_betekristan_sim_in">
                            <div class="form-group">
                            <label for="ye_temarkibet_betekristan_sim"> የተማርክበት ደብር ስም</label>
                            <input type="text" class="form-control form-control-Students border" name="ye_temarkibet_betekristan_sim">
                            @error('ye_temarkibet_betekristan_sim')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="phone"> ስልክ ቁጥር</label>
                            <input type="text" class="form-control form-control-Students border" name="phone" required>
                            @error('phone')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="facebook"> ፌስቡክ</label>
                            <input type="text" class="form-control form-control-Students border" name="facebook">
                            @error('facebook')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="email"> ኢሜል</label>
                            <input type="email" class="form-control form-control-Students border" name="email">
                            @error('email')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="ye_chiger_gize_tetari"> የችግር ጊዜ ተጠሪ ስም</label>
                            <input type="text" class="form-control form-control-Students border" name="ye_chiger_gize_tetari">
                            @error('ye_chiger_gize_tetari')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="ye_chiger_gize_phone"> የችግር ግዜ ተጠሪ ስልክ ቁጥር</label>
                            <input type="text" class="form-control form-control-Students border" name="ye_chiger_gize_phone">
                            @error('ye_chiger_gize_phone')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="ye_nesaha_abat_ale">የንስሀ አባት አለህ</label><br>
                                  <input type="radio" id="awo__nesah_abat_alegn" name="ye_nesaha_abat_ale" value="awo">
                                  <label for="">awo</label> &nbsp;
                                  <input type="radio" id="ayi_nesaha_abat_yeleginim" name="ye_nesaha_abat_ale" value="yelegnim">
                                  <label for="">yelegnim</label><br>
                            @error('ye_nesaha_abat_ale')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6" id="ye_nesaha_abt_sim">
                            <div class="form-group">
                            <label for="ye_nesaha_abat_sim">የንስሀ አባት አለህ ስም</label><br>
                            <select class="form-control" name="ye_nesaha_abat_sim" id="bach">
                                <option value="" selected>Select (Miretu) </option>
                                @foreach ($nesaha as $n )
                                 <option value="{{ $n->name }}">{{ $n->name }}</option>
                                @endforeach
                            </select>
                            <br><br>
                            @error('ye_nesaha_abat_sim')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="ye_sefer_new_ahu_yemitnorew"> አድራሻ</label>
                            <input type="text" class="form-control form-control-Students border" name="ye_sefer_new_ahu_yemitnorew">
                            @error('ye_sefer_new_ahu_yemitnorew')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="kihenet_alot"> ክህነት ካለዎት ምልክት ያድርጉ</label>
                            <input type="text" class="form-control form-control-Students border" name="kihenet_alot">
                            @error('kihenet_alot')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                            <label for="sintegna_amat"> ባች(ስንተኛ ዓመት) </label>
                            <input type="text" class="form-control form-control-Students border" name="sintegna_amat">
                            @error('sintegna_amat')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            </div>
                        </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn bg-primary"> ተማሪ ለመጨመር</button></button>
                        </div>
                    </form>
            </div>
              </div>
              <!-- /.card-body -->
            </div>

          </div>

          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <script>
document.addEventListener("DOMContentLoaded", function() {

 // oromic nesaha
 const eyyeeRadio = document.getElementById('eyyee_qabaa');
    const lakkiRadio = document.getElementById('lakki_hin_qabu');
    const yeNesahaAbatDiv = document.getElementById('ye_nesaha_abat');

    // Function to handle radio button change event
    function handleRadioChange() {
        if (eyyeeRadio.checked) {
            yeNesahaAbatDiv.style.display = 'block'; // Show the div
        } else if (lakkiRadio.checked) {
            yeNesahaAbatDiv.style.display = 'none'; // Hide the div
        }
    }

    // Add event listeners to the radio buttons
    eyyeeRadio.addEventListener('change', handleRadioChange);
    lakkiRadio.addEventListener('change', handleRadioChange);

    // Call the function initially to set the initial state

    //for amahric

    const awoalegnRadio = document.getElementById('awo__nesah_abat_alegn');
    const ayiyelegnimRadio = document.getElementById('ayi_nesaha_abat_yeleginim');
    const yeNesahaAbatsim = document.getElementById('ye_nesaha_abt_sim');

    // Function to handle radio button change event
    function handleRadioChanges() {
        if (awoalegnRadio.checked) {
            yeNesahaAbatsim.style.display = 'block'; // Show the div
        } else if (ayiyelegnimRadio.checked) {
            yeNesahaAbatsim.style.display = 'none'; // Hide the div
        }
    }

    // Add event listeners to the radio buttons
    awoalegnRadio.addEventListener('change', handleRadioChanges);
    ayiyelegnimRadio.addEventListener('change', handleRadioChanges);

    //amahric_tesatfo alachu
    const aw_tesatfo_alegnRadio = document.getElementById('aw_tesatfo_alegn');
    const ayi_tesatfo_yeleginimRadio = document.getElementById('ayi_tesatfo_yeleginim');

    const betignaw_wist_alachu = document.getElementById('betignaw_wist_alachu');
    const yetemark_course_yetignaw_new = document.getElementById('yetemark_course_yetignaw_new');
    const ye_temarkibet_betekristan_sim_in = document.getElementById('ye_temarkibet_betekristan_sim_in');

    // Function to handle radio button change event
    function handleRadioChangess() {
        if (aw_tesatfo_alegnRadio.checked) {
            betignaw_wist_alachu.style.display = 'block'; // Show the div
            yetemark_course_yetignaw_new.style.display = 'block'; // Show the div
            ye_temarkibet_betekristan_sim_in.style.display = 'block'; // Show the div
        } else if (ayi_tesatfo_yeleginimRadio.checked) {
            betignaw_wist_alachu.style.display = 'none'; // Show the div
            yetemark_course_yetignaw_new.style.display = 'none'; // Show the div
            ye_temarkibet_betekristan_sim_in.style.display = 'none'; // Show the div// Hide the div
        }
    }

    // Add event listeners to the radio buttons
    aw_tesatfo_alegnRadio.addEventListener('change', handleRadioChangess);
    ayi_tesatfo_yeleginimRadio.addEventListener('change', handleRadioChangess);

    // Call the function initially to set the initial state
    handleRadioChange();







  var awoRadioButton = document.getElementById("awo");
  var awo_tRadioButton = document.getElementById("awo_t");
  var yeleginimRadioButton = document.getElementById("yeleginim");

  var awo_alegnRadioButton = document.getElementById("awo_alegn");
  var ayi_yelegnimRadioButton = document.getElementById("ayi_yelegnim");


//change language
  var orRadioButton = document.getElementById("Oromo");
  var amButton = document.getElementById("amaharic");

  var oromoRadioButton = document.getElementById("or");
  var amahricRadioButton = document.getElementById("am");

  amButton.addEventListener("click", function(){
    if(amButton.checked){
        oromoRadioButton.style.display = "none";
        amahricRadioButton.style.display = "block";

    }
  });
  orRadioButton.addEventListener("click", function(){
    if(orRadioButton.checked){
        amahricRadioButton.style.display = "none";
        oromoRadioButton.style.display = "block";

    }
  });


  var yetemark_courseRadioButton = document.getElementById("yetemark_course");
  var ye_temarkibet_betekristan_simRadioButton = document.getElementById("ye_temarkibet_betekristan_sim");
  var textFieldDiv = document.getElementById("betignaw_wist");

  var ye_nesaha=document.getElementById("ye_nesaha");
  var ye_nesaha_abt=document.getElementById("ye_nesaha_abt");


  yeleginimRadioButton.addEventListener("click", function(){
    if(yeleginimRadioButton.checked){
        textFieldDiv.style.display = "none";
        yetemark_courseRadioButton.style.display = "none";
        ye_temarkibet_betekristan_simRadioButton.style.display = "none";
    }
  });
  awoRadioButton.addEventListener("click", function() {
    if (awoRadioButton.checked) {
      textFieldDiv.style.display = "block";
      yetemark_courseRadioButton.style.display = "block";
      ye_temarkibet_betekristan_simRadioButton.style.display = "block";

    } else  {
      textFieldDiv.style.display = "none";
    }
  });


  awo_tRadioButton.addEventListener("click",function(){
    if (awo_tRadioButton.checked) {
      textFieldDiv.style.display = "block";
      yetemark_courseRadioButton.style.display = "block";
      ye_temarkibet_betekristan_simRadioButton.style.display = "block";

    } else  {
      textFieldDiv.style.display = "none";
    }
  });


});


</script>
@endsection
