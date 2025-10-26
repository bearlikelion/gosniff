<?php namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class Controller extends BaseController
{
    public function __construct()
    {
        $this->client = new Client();
        $this->key = 'C145236CA576116034B14B9128AC060B';
    }

    public function details(Request $request, $id)
    {
        // app()->make('Piwik')->doTrackPageView('GO:Sniff.me - Details - ' . $id);

        if ($request->get('dump')) {
            $debug = true;
        } else {
            $debug = false;
        }

        $games = json_decode($this->client->get('http://api.steampowered.com/IPlayerService/GetOwnedGames/v0001/?key='.$this->key.'&steamid='.$id.'&format=json')
        ->getBody()->getContents());

        if ($debug) {
            d($games->response);
        }

        if (isset($games->response->game_count)) {
            $count = $games->response->game_count;
            $realCount = $count;

            foreach ($games->response->games as $game) {
                if ($game->appid == "730") {
                    $hours = floor($game->playtime_forever / 60);
                }

                if ($game->playtime_forever == 0) {
                    $realCount--;
                }
            }

            $return = [
                'account' => [
                    'gameCount' => $count,
                    'realGameCount' => $realCount,
                    'hoursPlayed' => $hours,

                ]
            ];
        }

        $stats = json_decode($this->client->get('http://api.steampowered.com/ISteamUserStats/GetUserStatsForGame/v0002/?appid=730&key='.$this->key.'&steamid='.$id)->getBody()->getContents());

        if ($debug) {
            d($stats->playerstats);
        }

        foreach ($stats->playerstats->stats as $stat) {
            switch ($stat->name) {
                case 'total_kills':
                    $kills = $stat->value;
                    break;
                case 'total_deaths':
                    $deaths = $stat->value;
                    break;
                case 'total_matches_won':
                    $wins = $stat->value;
                    break;
                case 'total_kills_headshot':
                    $headshots = $stat->value;
                    break;
                case 'total_wins_pistolround':
                    $pistolRounds = $stat->value;
                    break;
                case 'total_shots_fired':
                    $shotsFired = $stat->value;
                    break;
                case 'total_shots_hit':
                    $shotsHit = $stat->value;
                    break;
                case 'last_match_max_players':
                    $lmPlayers = $stat->value;
                    break;
                case 'last_match_kills':
                    $lmDeaths = $stat->value;
                    break;
                case 'last_match_deaths':
                    $lmKills = $stat->value;
                    break;
                case 'last_match_mvps':
                    $lmMVP = $stat->value;
                    break;
            }

            if ($this->strposa($stat->name, ['total_kills_', 'total_hits_', 'total_shots_']) !== false) {
                $key = explode('_', $stat->name);
                $key[2] = strtoupper($key[2]);
                $weapons[$key[2]][$key[1]] = $stat->value;
                $weapons[$key[2]]['name'] = $key[2];
            }
        }

        foreach ($weapons as $weapon) {
            if (!isset($weapon['kills']) || !isset($weapon['shots']) || !isset($weapon['hits'])) {
                unset($weapons[$weapon['name']]);
                continue;
            }

            $weapons[$weapon['name']]['accuracy'] = round(($weapon['hits'] / $weapon['shots']) * 100, 1);
            unset($weapons[$weapon['name']]['shots']);
            unset($weapons[$weapon['name']]['hits']);
        }

        usort($weapons, function ($a, $b) {
            return $b['kills'] - $a['kills'];
        });

        $weapons = array_slice($weapons, 0, 5);

        $return['stats'] = [
            'kdr' => round(($kills / $deaths), 2),
            'accuracy' => round(($shotsHit / $shotsFired) * 100, 1),
            'headshots' => round(($headshots / $kills) * 100, 1),
            'pistolRounds' => (isset($pistolRounds) ? $pistolRounds : 0),
            'lastMatch' => [
                'players' => $lmPlayers,
                'kills' => $lmKills,
                'deaths' => $lmDeaths,
                'mvps' => $lmMVP
            ],
            'wins' => $wins,
            'weapons' => $weapons
        ];

        if ($realCount <= 10) {
            // Smurf: 1 = certain  |  2 = possible
            if ($realCount <= 3 && $hours <= 200) {
                $smurf = 1;
            } else if ($hours <= 350) {
                $smurf = 2;
            }

            if (round(($kills / $deaths), 2) <= 0.5) {
                $smurf = 0;
            }
        }

        $return['account']['smurf'] = (isset($smurf) ? $smurf : false);

        if (!$debug) {
            return $return;
        }
    }

    public function status(Request $request)
    {
        $status = $request->get('data');

        preg_match_all("^STEAM_[0-1]:[0-1]:(\d+)^", $status, $matches);

        foreach ($matches[0] as $id) {
            $ids[] = $this->toCommunityID($id);
        }

        if (isset($ids)) {
            $steam = json_decode($this->client->get('http://api.steampowered.com/ISteamUser/GetPlayerSummaries/v0002/?key='.$this->key.'&steamids='.join(',', $ids))
            ->getBody($asString = true));

            foreach ($steam->response->players as $player) {
                $players[] = [
                    'id' => $player->steamid,
                    'url' => $player->profileurl,
                    'name' => $player->personaname,
                    'avatar' => $player->avatarfull,
                    'private' => ($player->communityvisibilitystate != 3 ? 'true' : false),
                    'lastOnline' => $player->lastlogoff
                ];
            }

            return response()->json([
                'players' => $players,
                'ids' => join(',', $ids)
            ]);
        } else {
            return response('Could not find any Steam IDs.', 403);
        }
    }

    public function bans(Request $request)
    {
        $ids = $request->get('ids');

        $bans = json_decode($this->client->get('http://api.steampowered.com/ISteamUser/GetPlayerBans/v1/?key='.$this->key.'&steamids='.$ids)
        ->getBody($asString = true));

        foreach ($bans->players as $player) {
            if ($player->VACBanned) {
                $players[$player->SteamId]['ban'] = [
                    'vac' => $player->NumberOfVACBans,
                    'days' => $player->DaysSinceLastBan
                ];
            }

            if ($player->NumberOfGameBans > 0) {
                $players[$player->SteamId]['ban'] = [
                    'overwatch' =>  $player->NumberOfGameBans,
                    'days' => $player->DaysSinceLastBan
                ];
            }
        }

        if (isset($players)) {
            return response()->json(['bans' => $players]);
        } else {
            return response('No Bans Found');
        }

        exit;
    }

    public function viewed(Request $request)
    {                
        app()->make('Piwik')->doTrackAction($request->get('id'), 'link');
        return response(200);
    }

    public function toCommunityID($id)
    {
        if (preg_match('/^STEAM_/', $id)) {
            $parts = explode(':', $id);
            return bcadd(bcadd(bcmul($parts[2], '2'), '76561197960265728'), $parts[1]);
        } elseif (is_numeric($id) && strlen($id) < 16) {
            return bcadd($id, '76561197960265728');
        }
    }

    public function strposa($haystack, $needles = [], $offset = 0)
    {
        $chr = [];

        foreach ($needles as $needle) {
            $res = strpos($haystack, $needle, $offset);
            if ($res !== false) {
                $chr[$needle] = $res;
            }
        }

        if (empty($chr)) {
            return false;
        }

        return min($chr);
    }
}
