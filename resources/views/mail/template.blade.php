<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <style>
        p {
            font-size: 12px;
        }

        .signature {
            font-style: italic;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div>
    <p>Hello, {{ $company->name }}</p>
    <p>New employees have joined. </p>
    <p class="signature">GR Tech</p>
</div>
</body>
</html>