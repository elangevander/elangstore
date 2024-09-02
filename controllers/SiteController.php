<?php

namespace app\controllers;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\web\UploadedFile;
use yii\web\Cookie;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm; 
use app\models\EntryForm;
use app\models\Toko;
use yii\helpers\BaseArrayHelper;
use yii\helpers\Json;

use app\models\Kategori;
use app\models\User;
use yii\db\ActiveRecord;

use app\models\Barang;
use app\models\Merk;
use app\models\Produsen;
// use GuzzleHttp\Psr7\UploadedFile;
use mysqli_sql_exception;

use function Psy\debug;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $htmlLogin = $this->renderPartial('v_login', array(
            'IsLoginValid'=> null,
            'flag'=> 'ini dari index'));
        $this->view->params['htmlLogin'] = $htmlLogin;
        $mainPageContentData = $this->renderMainPageContent();
        
        $this->layout = "layout-zay";
        return $this->render("v_mainpagecontent"
        , $mainPageContentData);

        
    }

    private function renderMainPageContent()
    {
        $htmlTopNew = $this->renderPartial('v_topnew');
        $htmlTopPopuler = $this->renderPartial('v_toppopuler');
        $htmlTopBuy = $this->renderPartial('v_topbuy');
        $htmlRegister = $this->renderPartial('v_register');
        return array(
            "top3new" => $htmlTopNew,
            "top3populer" => $htmlTopPopuler,
            "top3buy" => $htmlTopBuy,
            "registerPage" => $htmlRegister,
        );
    }
    public function actionLoginSubmit()
    {
        $test = User::findOne(
            array(
                "Username" => Yii::$app->request->post("username"),
                "Password" => md5(Yii::$app->request->post("password")), 
            )
            );
        $IsLoginValid = true;

        if(is_null($test) == true) {
            $IsLoginValid = false;
        }
        else
        {
            yii::$app->response->cookies->add(
                new Cookie(array(
                    'name' => 'idUser',
                    'value' => $test['ID'],
                    'expire' => strtotime("+ 60 minutes")
                ))
            );
            $IsLoginValid = true;

            if($test['TipeUser'] == 1) 
            {
                return Yii::$app->getresponse()->redirect(
                    array(
                        'konsumen/open-list-barang'
                    )
                    );
            }

            if($test['TipeUser'] == 2) 
            {
                return Yii::$app->getresponse()->redirect(
                    array(
                        'site/pedagang',
                    )
                    );
            }
        }
        //Check Validitas Login
        //Jika Login Valid Maka $IsLoginValid = True
        
        $htmlLogin = $this->renderPartial('v_login', array(
            'IsLoginValid'=> $IsLoginValid,
            'flag'=> 'dari login submit',
        ));
        $this->view->params['htmlLogin'] = $htmlLogin;
        //Render ulang tampilan v_mainpagecontent
        $mainPageContentData = $this->renderMainPageContent();
        $this->layout = "layout-zay";
        return $this->render("v_mainpagecontent"
        , $mainPageContentData);
    }

    public function actionRegisterSubmit()
    {
        $username = yii::$app->request->post('username');
        $password = yii::$app->request->post('password');
        $name = yii::$app->request->post('name');
        $email = yii::$app->request->post('email');
        $alamat = yii::$app->request->post('alamat');
        $tipeuser = yii::$app->request->post('tipeUser');
        
        $user = new User();
        $user['Username'] = $username;
        $user['Password'] = md5($password);
        $user['Name'] = $name;
        $user['Alamat'] = $alamat;
        $user['Email'] = $email;
        $user['TipeUser'] = $tipeuser;
        
        $user->save();

        yii::$app->response->redirect(['site/index']);

    }
    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function FormToko()
    {   
        $ID_USER = null; 
        $idUser = User::findAll(
            array(
                "ID" => $ID_USER,
            )
            );
        $ID_TOKO = null;
        $idToko = Toko::findAll(
            array(
                "idPedagang" => $ID_TOKO,
            )
            );
    }


    public function actionPedagang()
    {
        $command = Yii::$app->request->get("command");

        if( ($command == "") == true )
        {
          $command = Yii::$app->request->post("command");
        }

        Yii::info(
          "command = $command"
        );

        if(is_null($command) == true)
        {
            return $this->BarangDefault();
            //mau ngapain?
        }
        else if($command == "list")
        {
            return $this->BarangList();
        }
        else if($command == "opentoko")
        {
            $html = $this->OpenToko();
            return Json::encode(
                array(
                    'html'=> $html,
                )
            );
        }
        else if($command == "create")
        {
            // $this->BarangCreate();
        }
        else if($command == "submit")
        {
            // $this->BaranSubmit();
        }
        else if($command == "edit")
        {
            $dataBarang = $this->BarangEdit();

            echo Json::encode(
                array(
                    "dataBarang" =>$dataBarang,
                )
            );
        }
        else if($command == "delete")
        {
            $this->BarangDelete();
            echo Json::encode(
                array(
                    "status" => "ok",
                )
                );
        }
        else if($command == "barangadd")
        {
            // return $this->BarangAdd();

            $hasil = $this->BarangAdd();

            return Json::encode(
                array(
                    "status" => $hasil,
                )
            );
        }
        else if($command == "submittoko")
        {
            $this->SubmitToko();
        }
    }

    private function BarangAdd()
    {
        $data = Yii::$app->request->post("data");

        if($data['idbarang'] == -1) 
        {
            $gambar = UploadedFile::getInstanceByName("gambar");

            $barang = new Barang();
            $barang['idKategori'] = $data['idkategori'];
            $barang['idmerk'] = $data['idmerk'];
            $barang['nama'] = $data['nama'];
            $barang['deskripsi'] = $data['deskripsi'];
            $barang['harga'] = $data['harga'];
            $barang['stock'] = $data['stock'];
            $barang['image_name'] = $gambar->name;
    
            $barang->save();

            $path = 
              Yii::$app->basePath . DIRECTORY_SEPARATOR . 
              "web" . DIRECTORY_SEPARATOR .
              "images" . DIRECTORY_SEPARATOR . 
              "products" . DIRECTORY_SEPARATOR;

            $file_name = $gambar->name;

            $gambar->saveAs(
              $path . $file_name
            );


            return "ok";
            
        }
        else
        {
            $gambar = UploadedFile::getInstanceByName("gambar");

            $barang = Barang::findOne($data['idbarang']);
            
            $barang['idKategori'] = $data['idkategori'];
            $barang['idmerk'] = $data['idmerk'];
            $barang['nama'] = $data['nama'];
            $barang['deskripsi'] = $data['deskripsi'];
            $barang['harga'] = $data['harga'];
            $barang['stock'] = $data['stock'];
            $barang['image_name'] = $gambar->name;

            $barang->save();

            $barang->save();

            $path = 
              Yii::$app->basePath . DIRECTORY_SEPARATOR . 
              "web" . DIRECTORY_SEPARATOR .
              "images" . DIRECTORY_SEPARATOR . 
              "products" . DIRECTORY_SEPARATOR;

            $file_name = $gambar->name;

            $gambar->saveAs(
              $path . $file_name
            );
            
            return "ok";
        }
    }

    private function BarangDelete()
    {
        $intIDBarang = Yii::$app->request->get("idbarang");
        Barang::findOne($intIDBarang)->delete();

        return true;
    }

    private function BarangDefault()
     // Menampilkan View daftar barang dan form untuk membuat record barang.
    {
        
        $this->layout = "layout-zay-pedagang";

        $listKategori = null;
        $temp = Kategori::find()->orderBy("nama")->all();

        $listKategori = BaseArrayHelper::map($temp, "ID","nama");

        $listMerk = null;
        $temp = Merk::find()->orderBy("nama")->all();

        foreach($temp as $item)
        {
            $dataProdusen = null;
            $dataProdusen = Produsen::findOne(($item["idprodusen"]));

            $dataProdusen['nama'];

            $listMerk[] = array(
                "id_merk" => $item["id"],
                "nama_merk" => $item['nama'],
                "nama_produsen" =>$dataProdusen['nama']
            );
        };

        return $this->render(
            "v_list_barang", 
            array(
                "listKategori" => $listKategori,
                "listMerk" => $listMerk,
            )        
        );
    }

    private function BarangEdit()
    {
        $intIDBarang = Yii::$app->request->get("idbarang");
        $dataBarang = Barang::findOne($intIDBarang);
        return $dataBarang;
        
    }


    private function BarangList()
    {
        $listBarang = Barang::find()->all();
        
        // foreach($listBarang as $itemBarang)
        // {
        //     $kategori = Kategori::findOne($itemBarang['idKategori']);
        //     $itemBarang['idKategori'] = $kategori['nama'];

        //     $merk = Merk::findOne($itemBarang['idmerk']);
        //     $itemBarang['idmerk'] = $merk['nama'];
        // }
        $listBarang = Yii::$app->db->createCommand(
            "select
                barang.*,
                Kategori.nama as nama_kategori,
                Merk.nama as nama_merk
            from
                barang
                inner join Kategori on barang.idKategori = Kategori.ID
                inner join Merk on barang.idmerk = Merk.id",
            array(              
            )            
        )
        ->queryAll();

        return Json::encode(
            array(
                "status" => "ok",
                "listBarang" => $listBarang,
            )
            );
    }

    private function OpenToko()
    {
        $idUser = yii::$app->request->cookies['idUser']->value;
        $dataToko = Toko::find()->where(
            "idPedagang = :ID",
            array(
                ":ID" => $idUser,
                
            )
        )->one();
        
        $data = null;
        $isToko = false;

        if(is_null($dataToko) == true)
        {
            $isToko = false;
            $data = null;
        }else
        {
            $isToko = true;
            $data = $dataToko;

        }  
        
        return $this->renderPartial(
            'v_frm_toko',
            array(
                'isToko' => $isToko,
                'dataToko' => $data
            )
        );
    }

    private function SubmitToko()
    {
        $idUser = yii::$app->request->cookies['idUser']->value;
        $dataToko = Toko::find()->where(
            "idPedagang = :ID",
            array(
                ":ID" => $idUser,
                
            )
        )->one();
        
        $data = null;
        $isToko = false;

        if(is_null($dataToko) == true)
        {
            $toko = new Toko();
        }
        $dataToko['nama'] = Yii::$app->request->get('nama');
        $dataToko['alamat'] = Yii::$app->request->get('alamat');
        $dataToko['deskripsi'] = Yii::$app->request->get('deskripsi');
        $dataToko['noHandphone'] = Yii::$app->request->get('handphone');
        $dataToko['email'] = Yii::$app->request->get('email');
        $dataToko->save();
        
        return json::encode(
            array(
                "status" => "ok"
            )
        );
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
    public function actionSay()
    {
        $pesan = Yii::$app->request->get("pesan");
        return $this->render(
            'say', 
            ['message' => $pesan]
        );
    }

    public function actionEntry()
    {
        $model = new EntryForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            // valid data received in $model

            // do something meaningful here about $model ...

            return $this->render('entry-confirm', ['model' => $model]);
        } else {
            // either the page is initially displayed or there is some validation error
            return $this->render('entry', ['model' => $model]);
        }
    }
}





