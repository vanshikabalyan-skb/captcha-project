<?php

session_start();

$message = "";
$messageType = "";

$name = "";
$email = "";
$userMessage = "";


/*
|--------------------------------------------------------------------------
| Form Submission
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form data
    $name = trim($_POST["name"] ?? "");

    $email = trim($_POST["email"] ?? "");

    $userMessage = trim($_POST["message"] ?? "");

    $userCaptcha = trim($_POST["captcha"] ?? "");


    /*
    |--------------------------------------------------------------------------
    | Check CAPTCHA
    |--------------------------------------------------------------------------
    */

    if (!isset($_SESSION["captcha"])) {

        $message = "CAPTCHA expired. Please refresh the CAPTCHA.";
        $messageType = "error";

    } elseif (
        !hash_equals(
            (string) $_SESSION["captcha"],
            (string) $userCaptcha
        )
    ) {

        $message = "Invalid CAPTCHA. Please try again.";
        $messageType = "error";

    } else {

        /*
        |--------------------------------------------------------------------------
        | CAPTCHA Correct
        |--------------------------------------------------------------------------
        */

        $message = "CAPTCHA matched! Form submitted successfully.";
        $messageType = "success";

        // Remove CAPTCHA after successful verification
        unset($_SESSION["captcha"]);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Contact Us</title>

    <link
        rel="stylesheet"
        href="style.css"
    >

</head>

<body>

<div class="container">

    <h1>Contact Us</h1>


    <?php if ($message !== ""): ?>

        <div class="message <?php echo $messageType; ?>">

            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php endif; ?>


    <form
        method="POST"
        action="contact.php"
    >

        <!-- NAME -->

        <label for="name">
            Name <span>*</span>
        </label>

        <input
            type="text"
            id="name"
            name="name"
            placeholder="Enter your name"
            value="<?php echo htmlspecialchars($name); ?>"
            required
        >


        <!-- EMAIL -->

        <label for="email">
            Email <span>*</span>
        </label>

        <input
            type="email"
            id="email"
            name="email"
            placeholder="Enter your email"
            value="<?php echo htmlspecialchars($email); ?>"
            required
        >


        <!-- MESSAGE -->

        <label for="message">
            Message <span>*</span>
        </label>

        <textarea
            id="message"
            name="message"
            placeholder="Write your message here..."
            required
        ><?php echo htmlspecialchars($userMessage); ?></textarea>


        <!-- CAPTCHA -->

        <label>
            Enter CAPTCHA <span>*</span>
        </label>


        <div class="captcha-row">

            <img
                id="captchaImage"
                src="captcha.php"
                alt="CAPTCHA"
            >


            <button
                type="button"
                class="refresh-button"
                onclick="refreshCaptcha()"
                title="Refresh CAPTCHA"
            >

                ↻

            </button>

        </div>


        <div class="refresh-text">
            Refresh CAPTCHA
        </div>


        <!-- CAPTCHA INPUT -->

        <input
            type="text"
            id="captcha"
            name="captcha"
            placeholder="Enter the above code"
            autocomplete="off"
            required
        >


        <!-- SUBMIT -->

        <button
            type="submit"
            class="submit-button"
        >
            Submit
        </button>

    </form>

</div>


<script>

function refreshCaptcha() {

    const captchaImage =
        document.getElementById("captchaImage");

    /*
     * Adding a timestamp prevents the browser
     * from loading the old cached CAPTCHA.
     */

    captchaImage.src =
        "captcha.php?t=" + new Date().getTime();


    /*
     * Clear the old CAPTCHA input
     */

    document.getElementById("captcha").value = "";
}

</script>


</body>

</html>