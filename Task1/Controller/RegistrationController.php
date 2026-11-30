<?php
function validateName($Name)
{
    if($Name == "")
        {
            return "Name Required";
        }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
        {
            return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
        {
            return "Email Is Required";
        }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a Valid Email Address";
        }
    return "";
}

function validateWebsite($Website)
{
    if($Website == "")
        {
            return "Website Is Required";
        }
    if(!filter_var($Website, FILTER_VALIDATE_URL))
        {
            return "Enter a Valid Website URL";
        }
    return "";
}

function validateComment($Comment)
{
    if($Comment == "")
        {
            return "Comment Is Required";
        }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
        {
            return "Gender Is Required";
        }
    if(!in_array($Gender, ["Female", "Male", "Other"]))
        {
            return "Select a Valid Gender";
        }
    return "";
}

$Name = $Email = $Website = $Comment = $Gender = "";
$NameError = $EmailError = $WebsiteError = $CommentError = $GenderError = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Name = trim($_POST["Name"] ?? "");
        $Email = trim($_POST["Email"] ?? "");
        $Website = trim($_POST["Website"] ?? "");
        $Comment = trim($_POST["Comment"] ?? "");
        $Gender = trim($_POST["Gender"] ?? "");

        $NameError = validateName($Name);
        $EmailError = validateEmail($Email);
        $WebsiteError = validateWebsite($Website);
        $CommentError = validateComment($Comment);
        $GenderError = validateGender($Gender);

        if($NameError == "" && $EmailError == "" && $WebsiteError == "" && $CommentError == "" && $GenderError == "")
            {
                // Form validation successful
            }
    }
?>
