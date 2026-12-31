<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
  integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body>
  <div class="d-flex justify-content-center align-items-center">
    <div>
      <form
        id="generate"
        method="post"
        action="{{route('admin.setup-instagram.generate')}}"
        name="generate_form"
      >
        @csrf
        <input type="hidden" id="code" name="code" class="form-control" value="{{ $request->code }}">
      </form>
    </div>
  </div>
  <script>
    window.onload = function(){
      document.forms['generate_form'].submit();
    }
  </script>
</body>
</html>
