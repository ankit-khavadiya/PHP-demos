<?php

require 'first.php';
require 'second.php';

//    OOP....

// classand object
//class fruit{        // class
//    public $name;
//
//    function set_name($name){
//        $this->name = $name;
//    }
//    function get_name(){
//        return $this->name;
//    }
//}
//
//$fruit = new fruit();        // object
//$fruit->set_name('Ankit');
//echo $fruit->get_name();

// constructor and destructor

//class fruit2{
//
//    public $name;
//    public $color;
//
//    function __construct($name='ankit',$color='green'){
//        $this->name = $name;
//        $this->color = $color;
//    }
//
//    function __destruct(){
//        echo '<p>'.$this->name.' '.$this->color.'</p>';
//    }
////    function get_name(){
////        return $this->name.'<br> '.$this->color;
////    }
//}
//
//$fruit2 = new fruit2();
////echo $fruit2->get_name();

// Access Modifiers (Public ,Private ,Protected)

//class fruit{
//
//    public $name;
//
//    private $color;
//    protected $size;
//
//}
//$fruit = new fruit();
//$fruit->name = 'apple';
//$fruit->color = 'red';      // throw error
//$fruit->size = "small";     // throw error


//  inheritance

//class fruit{
//    public $name;
//
//    function __construct($name){
//        $this->name = $name;
//    }
//    public function get_name()
//    {
//        echo "this is the fruit name {$this->name}";
//    }
//}
//class strawberry extends fruit{
//     public function message(){
//        echo "this is the fruit of strawberry";
//    }
//}
//$strawberry = new strawberry("strawberry");
//$strawberry->message();
//$strawberry->get_name();


//class fruit{
//
//    public $name;
//
//    function __construct($name)
//    {
//        $this->name = $name;
//    }
//
//    protected function get_name()
//    {
//        echo "this is protected method and this is name {$this->name}";
//    }
//}
//
//class strawberry extends fruit{
//    function message(){
//        echo "this is strawberry message";
//
//        $this->get_name();            // extend protected method
//    }
//}
//
//$strawberry = new strawberry("strawberry");
//$strawberry->message();

//class fruit{
//    public $name;
//
//    function __construct($name)
//    {
//        $this->name = $name;
//    }
//
//    public function getName(){
//        echo "this is fruit name {$this->name}";
//    }
//}
//
//class strawberry extends fruit {
//    public $color;
//    function __construct($name,$color){
//        $this->name = $name;
//        $this->color = $color;
//    }
//    public function getName()
//    {
//        echo "this is fruit name {$this->name} and color {$this->color}";
//    }
//}
//
//$strawberry = new strawberry("strawberry",'red');
//echo $strawberry->getName();


//      Constant

//class goodbye{
//    const LIVING_MESSAGE = "Goodbye!";
//}
//echo goodbye::LIVING_MESSAGE;

//class goodbye1
//{
//    const LIVING_MESSAGE = "Goodbye!";
//    function get_message()
//    {
//        echo self::LIVING_MESSAGE;
//    }
//}
//class goodbye2 extends goodbye1{
//
//}
//
//$goodbye1 = new goodbye1();
//echo $goodbye1->get_message();


//      Abstract classes and methods

//abstract class car{
//    public $color;
//    function __construct($name){
//        $this->color = $name;
//    }
//    abstract function introduce();
//}
//
//class BMW extends car{
//    public function introduce(){
//        return $this->color;
//    }
//}
//
//$BMW = new bmw('bmw 200');
//echo $BMW->introduce();


//     interface

//interface Animal
//{
//    public function getName();
//}
//
//class cat implements Animal
//{
//    public function getName(){
//        return "Cat";
//    }
//}
//$Animal = new cat();
//echo $Animal->getName();


//   traits

//trait car
//{
//    public function meassage()
//    {
//        echo "Hello World";
//    }
//}
//
//trait car2
//{
//     function meassage1(){
//        echo "Hello World2";
//    }
//}
//
//class car3
//{
//    use car,car2;
//}
//
//$car3 = new car3;
//$car3->meassage();
//$car3->meassage1();


//      static methods

//class car{
//    static function Mustang()
//    {
//        echo 'hello world';
//    }
//}
//
//class car1{
//    public function Mustang(){
//        car::Mustang();
//    }
//}
//
//$car2 = new car1();
//$car2->Mustang();
//
//class car{
//    static function Mustang()
//    {
//        echo 'hello world';
//    }
//}
//
//class car1 extends Car{
//    public function Mustang1(){
//        parent::Mustang();          // using parent keyword
//    }
//}
//
//$car2 = new car1();
//$car2->Mustang1();


//    static properties

//class A {
//    static $car = "mustang";
//}
//
//echo A::$car;
//
//class A {
//    static $car = "mustang";
//}
//class B extends A
//{
//    static function getCar()
//    {
//         return parent::$car;
//    }
//}
//echo B::getCar();

trait A
{
   public function a(){
       echo "Hello traits".'<br>';
   }
   private function b(){
       echo "it is private method".'<br>';
   }
}
trait D
{
   public function a(){
       echo "Hello traits D".'<br>';
   }
}

class B{
    use A, D{
        D::a insteadof A;
        D::a as hi;
        A::b as public;
    }

}

$obj = new B();
$obj->hi();

$obj->b();



// namespace

//$obj = new first\A();
//$obj->hello();

//function getIterable():iterable{
//    return  ['a','b','c'];
//}