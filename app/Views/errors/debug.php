<!DOCTYPE html>
<html>
<head>
    <title>Application Error</title>
    <style>
        body { font-family: sans-serif; padding: 20px; line-height: 1.6; }
        .container { max-width: 800px; margin: 0 auto; background: #fff1f1; border: 1px solid #ffcfcf; padding: 20px; border-radius: 5px; }
        h1 { color: #d00; margin-top: 0; }
        pre { background: #f4f4f4; padding: 10px; border: 1px solid #ddd; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Unhandled Exception</h1>
        <p><strong>Message:</strong> <?php echo $exception->getMessage(); ?></p>
        <p><strong>File:</strong> <?php echo $exception->getFile(); ?> (Line: <?php echo $exception->getLine(); ?>)</p>
        <h3>Stack Trace:</h3>
        <pre><?php echo $exception->getTraceAsString(); ?></pre>
    </div>
</body>
</html>
