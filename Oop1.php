<?php
class Fruit{
	private $name;
	private $color;
	public function __construct($name,$color)
	{
		$this->name = $name;
		$this-> color = $color;
	}
	public function Intro (){
		echo "This fruit has " . $this->name;
		echo " and color is " .$this->color;
		echo ". This fruit is organic from Cao Phong. <br>";
	}
}//End of Fruit
class Orange extends Fruit // Lớp Orange kế thừa lớp Fruit
{
	public function message()
	{
		echo " This fruit is Orange <br>";
		
	}
}// end of Orange
// sử dụng
$fruit = new Orange("Orange", "green.");
$fruit->Intro();
?>