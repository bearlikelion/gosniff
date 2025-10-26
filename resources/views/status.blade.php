<div class="row" ng-show="players == null">
    <div class="col-md-8 col-md-offset-2">
        <div class="text-center">
            <p class="lead">Get the upper hand on your opponents</p>
            <p>See account details like games owned and time played. View any bans on record. Look at CS:GO specific statistics like weapon accuracy, match wins, pistol rounds won, and headshot percentage.</p>
            <p>Open console, type "status" and paste results below, or use our <a class="btn-sm btn-primary" ng-click="example()">example</a> information.</p>
        </div>

        <div class="text-center" ng-show="data != null && players == null">
            <i class="fa fa-5x fa-cog fa-spin"></i>
        </div>

        <div class="col-md-12">
            <p class="text-danger text-center" ng-show="error">{{error}}</p>

            <form novalidate ng-show="data == null && players == null">
                <textarea class="form-control" ng-model="status"></textarea>
                <input type="submit" class="btn btn-primary btn-block" ng-click="sniff(status)" value="Sniff!" >
            </form>
        </div>
    </div>
</div>