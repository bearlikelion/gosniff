<div class="results" ng-hide="players == null">
    <div class="row">
        <div class="col-md-12">
            <div class="reset col-md-3">
                <div class="input-group" ng-show="say">
                    <div class="input-group-addon">Say Summary</div>
                    <input type="text" class="form-control" value="{{say}}" onClick="this.select();">
                </div>
            </div>
            <div class="col-md-6">
                <div class="text-center text-warning" ng-show="summary"><h5>{{summary}}</h5></div>
            </div>
            <div class="reset col-md-3">
                <a class="btn btn-primary pull-right" ng-click="reset()">
                    Reset
                </a>
                <div class="clearfix"></div>
            </div>
        </div>
    </div>

    <div class="well" ng-repeat="player in players">
        <div class="row">
            <div class="col-md-4 text-center">
                <img class="img-rounded img-responsive" ng-src="{{player.avatar}}" alt="{{player.name}}" />
                <h3 class="text-center">
                    <a href="{{player.url}}" target="_blank" ng-click="view(player.url)">
                        {{player.name}}
                    </a>
                </h3>

                <h4 class="text-danger" ng-show="details[player.id].ban.vac">{{details[player.id].ban.vac}} VAC Ban - {{details[player.id].ban.days}} days ago</h4>

                <h4 class="text-danger" ng-show="details[player.id].ban.overwatch">{{details[player.id].ban.overwatch}} Overwatch Ban - {{details[player.id].ban.days}} days ago</h4>

                <h4 class="text-danger" ng-show="details[player.id].account.smurf == 1">Certain Smurf</h4>

                <h4 class="text-warning" ng-show="details[player.id].account.smurf == 2">Possible Smurf</h4>

                <h4 class="isDev text-center" ng-show="player.id == 76561197984176210">I made this!</h4>

                <h5><a href="{{player.url}}" target="_blank" ng-click="view(player.url)">{{player.url}}</a></h5>
            </div>

            <div class="col-md-8">
                <div class="text-center" ng-hide="player.private || details[player.id] != null">
                    <i class="fa fa-5x fa-spinner fa-pulse"></i>
                    <h5>Loading</h5>
                </div>

                <div class="stats" ng-show="details[player.id].stats != null">
                    <div class="col-md-6">
                        <div class="panel panel-default">
                            <div class="panel-heading">Account Details</div>
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <span class="lead">KDR</span>
                                    <span class="value">{{details[player.id].stats.kdr}}</span>
                                </li>
                                <li class="list-group-item">
                                    <span class="lead">Accuracy</span>
                                    <span class="value">{{details[player.id].stats.accuracy}}%</span>
                                </li>
                                <li class="list-group-item">
                                    <span class="lead">Headshots</span>
                                    <span class="value">{{details[player.id].stats.headshots}}%</span>
                                </li>
                                <li class="list-group-item">
                                    <span class="lead">Matches Won</span>
                                    <span class="value">{{details[player.id].stats.wins}}</span>
                                </li>
                                <li class="list-group-item">
                                    <span class="lead">Pistol Rounds Won</span>
                                    <span class="value">{{details[player.id].stats.pistolRounds}}</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="panel panel-default">
                            <div class="panel-heading">Top 5 Weapons</div>
                            <ul class="list-group" ng-repeat="weapon in details[player.id].stats.weapons">
                                <li class="list-group-item">
                                    <span class="lead">{{weapon.name}}</span>
                                    <span class="weapon-value">
                                        {{weapon.kills}} kills <small>{{weapon.accuracy}}% accuracy</small>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="text-danger text-center private" ng-show="player.private">
                    <h1>Private Profile</h1>
                </div>

                <div class="text-danger text-center" ng-show="details[player.id].failed">
                    <h5>Failed</h5>
                </div>
            </div>


            <div class="row" ng-show="details[player.id].stats != null">
                <div class="col-md-12 detail-footer text-center">
                    <hr />
                    <div class="col-md-4">
                        <span ng-show="details[player.id].account.hoursPlayed">
                            {{details[player.id].account.hoursPlayed}} hours played |
                        </span>
                        <span ng-show="details[player.id].account.gameCount">
                            {{details[player.id].account.gameCount}} games on steam
                        </span>
                    </div>

                    <div class="col-md-8">
                        Last Match: {{player.name}} went {{details[player.id].stats.lastMatch.kills}}-{{details[player.id].stats.lastMatch.deaths}} and had {{details[player.id].stats.lastMatch.mvps}} MVP in a game with {{details[player.id].stats.lastMatch.players}} players
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>