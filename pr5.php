<html>
<body>

<!--
Get : Get is Default Method in Form Tag
 	Data will be visible on URL
	Its Not Secure method to pass sensitive data like Password.
	Its Used for Sorting and Searching Records 

Post: 
	Post is Secure method to pass data
	Always use this method.

-->

<form method='post' action='process.php'>

NO1 :<input type='number' placeholder='Enter No1' autocomplete='off' name='txt1' required />

NO2 :<input type='number' autocomplete='off' placeholder='Enter No2'  name='txt2' required/>

<input type='submit'/>

</form>
</body>
</html>