<?php
if(mail(
    "maneesha.k2005@gmail.com",
    "Test Mail",
    "Mail system is working",
    "From: Hotel Test <maneesha.k2005@gmail.com>"
)){
    echo "Mail Sent";
}else{
    echo "Mail Failed";
}