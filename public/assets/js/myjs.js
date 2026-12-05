 //New Ajax Login check start here
 jQuery("#btnLogin").click(function(e) {
     e.preventDefault();
     jQuery(".PageLoaderGo").show();
     var username = jQuery("#Username").val();
     var password = jQuery("#Password").val();

     if (username == "") {
         jQuery(".login-username").text("Please Enter Username");
     } else {
         jQuery(".login-username").text("");
     }

     if (password == "") {
         jQuery(".login-password").text("Please Enter Password");
     } else {
         jQuery(".login-password").text("");
     }

     if (username == "" || password == "") {
         jQuery(".PageLoaderGo").hide();
         return false;
     } else {
         $.ajax({
             url: "https://paylink.com/" + "login/checkPassword",
             type: 'POST',
             data: { username: username, password: password },
             success: function(data) {
                 var obj = jQuery.parseJSON(data);
                 console.log(obj);
                 jQuery(".login-status").html("<span style='color:" + obj.color + "'>" + obj.msg + "</span>");
                 if (obj.send == "yes") {
                     $('form#form2').submit();
                 } else {
                     jQuery(".PageLoaderGo").hide();
                 }
             }
         });
         return false;
     }

 });
 //New Ajax Login check Ends here
 function autocomplete(inp, arr) {
     /*the autocomplete function takes two arguments,
     the text field element and an array of possible autocompleted values:*/
     var currentFocus;
     /*execute a function when someone writes in the text field:*/
     inp.addEventListener("input", function(e) {
         var a, b, i, val = this.value;
         /*close any already open lists of autocompleted values*/
         closeAllLists();
         if (!val) { return false; }
         currentFocus = -1;
         /*create a DIV element that will contain the items (values):*/
         a = document.createElement("DIV");
         a.setAttribute("id", this.id + "autocomplete-list");
         a.setAttribute("class", "autocomplete-items");
         /*append the DIV element as a child of the autocomplete container:*/
         this.parentNode.appendChild(a);
         /*for each item in the array...*/
         for (i = 0; i < arr.length; i++) {
             /*check if the item starts with the same letters as the text field value:*/
             if (arr[i].substr(0, val.length).toUpperCase() == val.toUpperCase()) {
                 /*create a DIV element for each matching element:*/
                 b = document.createElement("DIV");
                 /*make the matching letters bold:*/
                 b.innerHTML = "<strong>" + arr[i].substr(0, val.length) + "</strong>";
                 b.innerHTML += arr[i].substr(val.length);
                 /*insert a input field that will hold the current array item's value:*/
                 b.innerHTML += "<input type='hidden' value='" + arr[i] + "'>";
                 /*execute a function when someone clicks on the item value (DIV element):*/
                 b.addEventListener("click", function(e) {
                     /*insert the value for the autocomplete text field:*/
                     inp.value = this.getElementsByTagName("input")[0].value;
                     /*close the list of autocompleted values,
                     (or any other open lists of autocompleted values:*/
                     closeAllLists();
                 });
                 a.appendChild(b);
             }
         }
     });
     /*execute a function presses a key on the keyboard:*/
     inp.addEventListener("keydown", function(e) {
         var x = document.getElementById(this.id + "autocomplete-list");
         if (x) x = x.getElementsByTagName("div");
         if (e.keyCode == 40) {
             /*If the arrow DOWN key is pressed,
             increase the currentFocus variable:*/
             currentFocus++;
             /*and and make the current item more visible:*/
             addActive(x);
         } else if (e.keyCode == 38) { //up
             /*If the arrow UP key is pressed,
             decrease the currentFocus variable:*/
             currentFocus--;
             /*and and make the current item more visible:*/
             addActive(x);
         } else if (e.keyCode == 13) {
             /*If the ENTER key is pressed, prevent the form from being submitted,*/
             e.preventDefault();
             if (currentFocus > -1) {
                 /*and simulate a click on the "active" item:*/
                 if (x) x[currentFocus].click();
             }
         }
     });

     function addActive(x) {
         /*a function to classify an item as "active":*/
         if (!x) return false;
         /*start by removing the "active" class on all items:*/
         removeActive(x);
         if (currentFocus >= x.length) currentFocus = 0;
         if (currentFocus < 0) currentFocus = (x.length - 1);
         /*add class "autocomplete-active":*/
         x[currentFocus].classList.add("autocomplete-active");
     }

     function removeActive(x) {
         /*a function to remove the "active" class from all autocomplete items:*/
         for (var i = 0; i < x.length; i++) {
             x[i].classList.remove("autocomplete-active");
         }
     }

     function closeAllLists(elmnt) {
         /*close all autocomplete lists in the document,
         except the one passed as an argument:*/
         var x = document.getElementsByClassName("autocomplete-items");
         for (var i = 0; i < x.length; i++) {
             if (elmnt != x[i] && elmnt != inp) {
                 x[i].parentNode.removeChild(x[i]);
             }
         }
     }
     /*execute a function when someone clicks in the document:*/
 }

 /*An array containing all the country names in the world:*/
 var states = ["Andhra Pradesh", "Arunachal Pradesh", "Assam", "Bihar", "Chhattisgarh", "Goa", "Gujarat", "Haryana", "Himachal Pradesh", "Jammu and Kashmir", "Jharkhand", "Karnataka", "Kerala", "Madhya Pradesh", "Maharashtra", "Manipur", "Meghalaya", "Mizoram", "Nagaland", "Odisha", "Punjab", "Rajasthan", "Sikkim", "Tamil Nadu", "Telangana", "Tripura", "Uttar Pradesh", "Uttarakhand", "West Bengal"];

 /*initiate the autocomplete function on the "myInput" element, and pass along the countries array as possible autocomplete values:*/

 function getCityName() {

     if (document.getElementById('myState').selectedIndex != 0) {
         document.getElementById('hidStateCode').value = $("#myState")[0].options[document.getElementById('myState').selectedIndex].getAttribute('value');
         $.ajax({
             type: "GET",
             url: "https://paylink.com/city_list/getCity/" + document.getElementById('myState').value,
             success: function(html) {
                 $("#myCity").html(html);
             }
         });
     }
 }

 $(document).ready(function() {

     $("#contact").validate({
         rules: {
             name: {
                 required: true
             },
             number: {
                 required: true,
             },
             email: {
                 required: true,
                 email: true
             },
             identity: {
                 required: true,
             },
             message: {
                 required: true,
             }
         },
         messages: {
             name: {
                 required: "Please Enter Name"
             },
             number: {
                 required: "Please Enter Number",
             },
             email: {
                 required: "Please Enter Email",
                 email: "Invalid email format, Please enter your correct email.",
             },
             number: {
                 required: "Please Select Identity",
             },
             message: {
                 required: "Please Enter Message",
             },
         },
         errorPlacement: function(error, element) {
             if (element.attr("name") == "role") {
                 error.insertAfter(element.parent("div"));
             } else {
                 error.insertAfter(element);
             }
         },

         submitHandler: function(form) {
             var Yourname = $("#Yourname").val();
             var UserPhone = $("#UserPhone").val();
             var UserEmail = $("#UserEmail").val();
             var Message = $("#Message").val();
             var identity = $("#identity").val();
             var btnsignincontact = $("#btnsignincontact").val();

             $.ajax({
                 url: "https://paylink.com/login",
                 type: 'POST',
                 data: { fname: Yourname, lname: "", number: UserPhone, email: UserEmail, message: Message, addres: "", pincode: "", state_id: 0, city_id: 0, role: identity, btnsignin: btnsignincontact },
                 error: function() {
                     alert('Something is wrong');
                 },
                 success: function(data) {
                     console.log(data);
                     if (data == 'success') {
                         $("#messageContact").show();
                         $('#messageContact').html('<i class="fa fa-check" aria-hidden="true" style="color:green;"></i></br><div style="color:green;font-size:25px;">Your contact details save successfully.</div>');
                         $("#Yourname").val('');
                         $("#UserPhone").val('');
                         $("#UserEmail").val('');
                         $("#identity").val('');
                         $("#Message").val('');

                         // $('.PopupRight').html('<i class="fa fa-check" aria-hidden="true" style="color:green;"></i></br><div style="color:green;">Your contact details save successfully.</div>');
                     } else if (data === 'failure') {
                         var message = document.getElementById("messageRegister");
                         $("#messageContact").show();
                         $('#messageContact').html('<div style="color:red;"> Something went wrong.</div>');
                     }
                 }
             });
         }

     });




     $("#form1").validate({
         rules: {
             firstname: {
                 required: true
             },
             lastname: {
                 required: true
             },
             email: {
                 required: true,
                 email: true
             },
             number: {
                 required: true,
                 remote: {
                     url: "https://paylink.com/login/chkduplicatemobile",
                     type: "post",
                     data: { email: function() { return $('#number').val(); } },
                 }
             },
             address: {
                 required: true,
             },
             state_id: {
                 required: true,
             },
             city_id: {
                 required: true,
             },
             pincode: {
                 required: true
             },
             role: {
                 required: true
             },
             agree: {
                 required: true
             },
         },
         messages: {
             firstname: {
                 required: "Please Enter First Name"
             },
             lastname: {
                 required: "Please Enter Last Name"
             },
             email: {
                 required: "Please Enter Email",
                 email: "Invalid email format, Please enter your correct email.",
             },
             number: {
                 required: "Please Enter Number",
                 remote: "These number is allready exits."
             },
             address: {
                 required: "Please Enter Addres"
             },

             state_id: {
                 required: "Please Select State"
             },
             city_id: {
                 required: "Please Select City"
             },

             pincode: {
                 required: "Please Enter Pincode"
             },
             role: {
                 required: "Please Select Role"
             },
             agree: {
                 required: "Please Agree Terms & Conditions"
             }
         },
         errorPlacement: function(error, element) {
             if (element.attr("name") == "role") {
                 error.insertAfter(element.parent("div"));
             } else {
                 error.insertAfter(element);
             }
         },

         submitHandler: function(form) {
             var Firstname = $("#Firstname").val();
             var Lastname = $("#Lastname").val();
             var MobileNumber = $("#MobileNumber").val();
             var REmail = $("#REmail").val();
             var Address = $("#Address").val();
             var Pincode = $("#Pincode").val();
             var myState = $("#myState").val();
             var myCity = $("#myCity").val();
             var role = $('input[name="role"]:checked').val();
             var btnsignin = $("#btnsignin").val();
             $.ajax({
                 url: "https://paylink.com/login",
                 type: 'POST',
                 data: { fname: Firstname, lname: Lastname, number: MobileNumber, email: REmail, addres: Address, pincode: Pincode, state_id: myState, city_id: myCity, role: role, btnsignin: btnsignin },
                 error: function() {
                     alert('Something is wrong');
                 },
                 success: function(data) {
                     console.log(data);
                     if (data == 'success') {
                         clearformdata();
                         var message = document.getElementById("messageRegister");
                         $("#messageRegister").show();
                         $('#messageRegister').html('<i class="fa fa-check" aria-hidden="true" style="color:green;"></i></br><div style="color:green;font-size:25px;text-align:center">Your contact details save successfully.</div>');
                     } else if (data == 'askotp') {

                         document.getElementById("hidnumber").value = MobileNumber;
                         $("#SignupMain").hide();
                         var message = document.getElementById("messageRegister");
                         message.style.display = "block";
                         $('#messageRegister').html('<i class="fa fa-check" aria-hidden="true" style="color:green;"></i></br><div style="color:green;font-size:25px;text-align:center">Please Enter One Time Password.</div>');
                         $('#SignupOtpMain').show();

                     } else if (data === 'failure') {
                         var message = document.getElementById("messageRegister");
                         $("#messageRegister").show();
                         $('#messageRegister').html('<div style="color:red;"> Something went wrong.</div>');
                     }
                 }
             });
         }
     });



     $("#form2").validate({
         rules: {
             txtUsername: {
                 required: true
             },
             txtPassword: {
                 required: true
             },
         },
         messages: {
             txtUsername: {
                 required: "Please Enter Username"
             },
             txtPassword: {
                 required: "Please Enter Password"
             },
         },
         errorPlacement: function(error, element) {
             if (element.attr("name") == "role") {
                 error.insertAfter(element.parent("div"));
             } else {
                 error.insertAfter(element);
             }
         },
     });





     //Forgot Password

     $("#forgotpasswordform").validate({
         rules: {
             txtMobile: {
                 required: true
             },
         },
         messages: {
             txtMobile: {
                 required: "Please Enter Mobile No."
             },
         },
         errorPlacement: function(error, element) {
             if (element.attr("name") == "role") {
                 error.insertAfter(element.parent("div"));
             } else {
                 error.insertAfter(element);
             }
         },
         submitHandler: function(form) {
             var mobile_no = $("#mobile_no").val();

             $.ajax({
                 url: "https://paylink.com/forgot/doforgot",
                 type: 'POST',
                 data: { txtMobile: mobile_no },
                 error: function() {
                     alert('Something is wrong');
                 },
                 success: function(data) {
                     if (data == 'success') {
                         var message = document.getElementById("messageForgot");
                         message.style.display = "block";
                         $('#messageForgot').html('<p style="color:green;">Your Login password has been sent to your mobile please check mobile.</p>');
                         setTimeout(function() {
                             message.style.display = "none"
                         }, 5000);
                     } else if (data === 'failure') {
                         var message = document.getElementById("messageForgot");
                         message.style.display = "block";
                         $('#messageForgot').html('<p style="color:red;">' + mobile_no + ' is invalid mobile number. Please enter valid mobile.</p>');
                         setTimeout(function() {
                             message.style.display = "none"
                         }, 5000);
                     }
                 }
             });
         }
     });

 });

 function clearformdata() {
     document.getElementById("hidnumber").value = "";
     document.getElementById("Firstname").value = "";
     document.getElementById("Lastname").value = "";
     document.getElementById("MobileNumber").value = "";
     document.getElementById("REmail").value = "";
     document.getElementById("Address").value = "";
     document.getElementById("Pincode").value = "";
     document.getElementById("myState").value = "";
     document.getElementById("myCity").value = "";
     document.getElementById("agree").checked = false;
 }

 function isNumberKey(evt) {
     var charCode = (evt.which) ? evt.which : event.keyCode
     if (charCode > 31 && (charCode < 48 || charCode > 57))
         return false;

     return true;
 }



 // Owl Carousel Slider
 $(document).ready(function() {
     $(function() {
         $('[data-toggle="popover"]').popover()
     })
     $(".BannerMain .owl-carousel").owlCarousel({
         animateIn: 'fadeIn', // add this
         animateOut: 'fadeOut', // and this
         autoplay: true,
         loop: true,
         dotClass: true,
         navigation: true,
         singleItem: true,
         transitionStyle: "fade",
         margin: 0,
         items: 2.5,
     });

     $('.ServiceSlider .owl-carousel').owlCarousel({
         loop: false,
         nav: false,
         autoplay: true,
         items: 1.5,
         responsive: {
             0: {
                 items: 1.15
             },
             600: {
                 items: 1.5
             },
             880: {
                 items: 2.5
             },
             1280: {
                 items: 3.5
             },
             1480: {
                 items: 4.5
             }
         }
     });




 });