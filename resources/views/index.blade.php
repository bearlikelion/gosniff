<!DOCTYPE html>
<html lang="en" ng-app="gosniffMe">
    <head>
        <title>GO:Sniff.me</title>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Latest compiled and minified CSS -->
        <link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
        <link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css">

        <style>
            html, body{
                height: 100%;
            }

            html {
                position: relative;
            }

            body {
                background: url('http://cdn.akamai.steamstatic.com/steamcommunity/public/images/items/730/ef7cb44d312df5038cba0f69a0901da427900645.jpg') no-repeat center center;
                background-attachment: fixed;
            }

            a {
                cursor: pointer;
            }

            hr {
                margin-top: 0px;
            }

            span small {
                font-size: 8pt;
                display: block;
            }

            form, .results {
                margin: 10px 0;
            }

            .reset {
                margin-bottom: 10px;
            }

            .detail-footer {
                color: #777;
            }

            .header {
                height: 157px;
                border-bottom: 1px solid #cccccc;
                background: url('http://media.steampowered.com/steamcommunity/public/images/items/730/b266852197dde38e002a58d75e65a4d877eaadde.jpg') no-repeat center center;
                background-size: cover;
            }

            .page-header {
                color: #fff;
                margin: 15px 10px;
                padding-bottom: 0;
                border-bottom: none;
                text-shadow: 2px 2px 2px #000;
            }

            .panel .lead {
                font-size: 14pt;
            }

            .panel .value {
                float: right;
                font-size: 12pt;
            }

            .panel .weapon-value {
                float: right;
                font-size: 12pt;
                margin-top: -5px;
                text-align: right;
            }

            .fill {
                height: 100%;
            }

            .container {
                background: #ffffff;
                padding: 0 10px;
                overflow-x: hidden;
            }

            .container .text-muted {
                margin: 20px 0;
            }

            .details {
                float: right;
                padding-top: 10px;
            }

            .private {
                margin-top: 10%;
            }

            .results img {
                margin: 0 auto;
            }

            .isDev {
                color: #3C763D;
                font-size: 14pt;
            }

            .lead {
                margin: 20px 0;
                font-size: 24pt;
            }

            .form-control {
                border-radius: 0;
            }
        </style>
    </head>

    <body>
        <div class="container" ng-controller="StatusFormCtrl">
            <div class="header row">
                <div class="page-header">
                    <div class="col-md-2">
                        <img class="img-responsive img-square hidden-sm" src="/images/logo.png">
                    </div>
                    <div class="col-md-10">
                        <h1>GO:Sniff.me</h1>
                        <h3>Counter-Strike: Global Offensive tool</h3>
                    </div>
                </div>
            </div>

            @include('status')

            @include('results')

            <footer class="col-md-12">
                <p class="text-center text-muted">Made by <a href="http://arneman.me" target="_blank" ng-click="view('http://arneman.me')">Mark</a> a.k.a <a href="http://steamcommunity.com/id/m4rx" target="_blank" ng-click="view('http://steamcommunity.com/id/m4rx')">Marx</a></p>
            </footer>
        </div>

        <!-- Latest compiled and minified JavaScript -->
        <script src="http://code.jquery.com/jquery-2.1.3.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
        <script src="/angular/angular.min.js"></script>
        <script src="/js/controllers.js"></script>
        <script>
          (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
          (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
          m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
          })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

          ga('create', 'UA-62460904-1', 'auto');
          ga('send', 'pageview');
        </script>
    </body>
</html>
