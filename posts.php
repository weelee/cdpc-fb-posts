<!DOCTYPE html>
<head>
<title>JSON parse</title>
<style>
body
{
  font-family: Arial, Helvetica, sans-serif;
  font-size: 15px;
  padding: 20px;
}
.row-wrap
{
  border: dotted 2px #aaa;
  padding: 5px;
}
.row
{
  padding: 5px;
}
.row + .row
{
  border-top: dashed 1px #aaa;
}
.link
{

}
.link .picture,
.link .message
{
  display: inline-block;
  vertical-align: middle;
}
</style>
</head>
<body>
<h2>Facebook</h2>
<div class="row-wrap">
<?php 
$filedata = file_get_contents ('posts.json');
$posts = json_decode ($filedata, true);
foreach ($posts['data'] as $post)
{
  ?>
  <div class="row post">
    <a class="link post" href="<?php print $post['link']; ?>" target="_blank">
      <img class="picture" src="<?php print $post['picture']; ?>" />
      <span class="message"><?php print $post['message']; ?></span>
    </a>
  </div>
  <?php
}
?>
</div>
</body>
</html>