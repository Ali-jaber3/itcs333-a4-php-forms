<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';



// save form values
$name = '';
$email = '';
$message = '';

// for save if have eror
$errors = [];


// for save from XSS
function escape(string $value): string
{
    return htmlspecialchars($value,ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

}


// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // get submitted values safely
    //isset for chace is have data
    $name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';

    $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';

    $message = isset($_POST['message']) && is_string($_POST['message']) ? trim($_POST['message']) : '';

    // Validate name
    if (!validate_required($name)) 
        {
        $errors['name'] = 'Name is required.';  
        }
        
        elseif (!validate_length($name, 2, 60))
         {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
          }


    // Validate email
    if (!validate_email($email)) 
      {
        $errors['email'] = 'Please enter a valid email address.';
      }

    // Validate message
    if (!validate_required($message)) 
      {
        $errors['message'] = 'Message is required.';
      }
    elseif (!validate_length($message, 10, 1000)) 
      {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
      }

    // Redirect if all fields are valid
    if (empty($errors)) 
      {
        header('Location: index.php?success=1', true, 303);
        exit;
      }
}


// Check success state after اعادة التوجيه
$success = $_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['success']) && $_GET['success'] === '1';



//  TODO: implement the form handling here.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <!-- TODO: render the form, inline errors, and repopulated values -->

  <?php if ($success): ?>
    <p>form was submitted successfully</p>
  <?php endif; ?>

  <form method="post" action="index.php">

    <label>Name<input type="text" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"></label><br>

    <?php if (isset($errors['name'])): ?>
      <p><?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <label>Email<input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"> </label><br>

    <?php if (isset($errors['email'])): ?>
      <p><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <label>Message<textarea name="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea></label><br>

    <?php if (isset($errors['message'])): ?>
      <p><?= htmlspecialchars($errors['message'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <button type="submit">Send</button>

  </form>
</body>
</html>
