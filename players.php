<?php

$pageName = "Players";
include 'header.php';
include 'sidebar.php';

$allTimeBestWeek = getAllTimeBestWeek();

// Collect ordered columns from data
$allTimeCols = [];
foreach ($allTimeBestWeek as $spots) {
    foreach ($spots as $pos => $stuff) {
        if (!in_array($pos, $allTimeCols)) $allTimeCols[] = $pos;
    }
}

// Collect unique manager names for filter buttons
$allTimeManagerNames = [];
foreach ($allTimeBestWeek as $spots) {
    foreach ($spots as $stuff) {
        if (!empty($stuff['manager']) && !in_array($stuff['manager'], $allTimeManagerNames)) {
            $allTimeManagerNames[] = $stuff['manager'];
        }
    }
}
sort($allTimeManagerNames);

?>

<div class="app-content content">
    <div class="content-wrapper">

        <div class="content-body">
            <!-- Tabs Navigation -->
            <div class="row mb-1">
                <div class="col-sm-12">
                    <div class="tab-buttons-container">
                        <button class="tab-button active" id="all-players-tab" onclick="showCard('all-players', true)">All Players</button>
                        <button class="tab-button" id="top-seasons-tab" onclick="showCard('top-seasons', true)">Top Seasons</button>
                        <button class="tab-button" id="top-weeks-tab" onclick="showCard('top-weeks', true)">Top Weeks</button>
                        <button class="tab-button" id="players-by-manager-tab" onclick="showCard('players-by-manager', true)">Players by Manager</button>
                        <button class="tab-button" id="best-teams-tab" onclick="showCard('best-teams', true)">Top Team Players</button>
                        <button class="tab-button" id="top-performers-all-tab" onclick="showCard('top-performers-all', true)">Top Performers</button>
                        <button class="tab-button" id="free-agents-tab" onclick="showCard('free-agents', true)">Free Agents</button>
                        <button class="tab-button" id="nfl-teams-tab" onclick="showCard('nfl-teams', true)">NFL Teams</button>
                    </div>
                </div>
            </div>

            <div class="row card-section" id="all-players">
                <div class="col-sm-12 table-padding">
                    <div class="card">
                        <div class="card-header">
                            <h4>All Players</h4>
                        </div>
                        <div class="card-body" style="direction: ltr;">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table class="table table-striped nowrap" id="datatable-players">
                                        <thead>
                                            <th></th>
                                            <th>Player</th>
                                            <th>Points</th>
                                            <th>Seasons</th>
                                            <th>Points Per Season</th>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row card-section" id="top-seasons" style="display: none;">
                <div class="col-sm-12 col-md-6 table-padding">
                    <div class="card">
                        <div class="card-header">
                            <h4>Top Player Seasons</h4>
                            <span id="seasons-filter-btns">
                                <a type="button">QB</a>
                                &nbsp;|&nbsp;
                                <a type="button">RB</a>
                                &nbsp;|&nbsp;
                                <a type="button">WR</a>
                                &nbsp;|&nbsp;
                                <a type="button">TE</a>
                                &nbsp;|&nbsp;
                                <a type="button">DEF</a>
                                &nbsp;|&nbsp;
                                <a type="button">K</a>
                            </span>
                            &nbsp;|&nbsp;
                            <a type="button" id="seasons-show-all">Show All</a>
                        </div>
                        <div class="card-body" style="direction: ltr;">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table class="table table-striped nowrap table-responsive" id="datatable-playerSeasons">
                                        <thead>
                                            <th>Year</th>
                                            <th>Manager</th>
                                            <th></th>
                                            <th>Player</th>
                                            <th>Team</th>
                                            <th>Position</th>
                                            <th>Points</th>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row card-section" id="top-weeks" style="display: none;">
                <div class="col-sm-12 col-md-6 table-padding">
                    <div class="card">
                        <div class="card-header">
                            <h4>Top Player Weeks</h4>
                            <span id="weeks-filter-btns">
                                <a type="button">QB</a>
                                &nbsp;|&nbsp;
                                <a type="button">RB</a>
                                &nbsp;|&nbsp;
                                <a type="button">WR</a>
                                &nbsp;|&nbsp;
                                <a type="button">TE</a>
                                &nbsp;|&nbsp;
                                <a type="button">DEF</a>
                                &nbsp;|&nbsp;
                                <a type="button">K</a>
                            </span>
                            &nbsp;|&nbsp;
                            <a type="button" id="weeks-show-all">Show All</a>
                        </div>
                        <div class="card-body" style="direction: ltr;">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table class="table table-striped nowrap table-responsive" id="datatable-playerWeeks">
                                        <thead>
                                            <th>Year</th>
                                            <th>Week</th>
                                            <th>Manager</th>
                                            <th></th>
                                            <th>Player</th>
                                            <th>Team</th>
                                            <th>Position</th>
                                            <th>Points</th>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row card-section" id="players-by-manager" style="display: none;">
                <div class="col-sm-12 table-padding">
                    <div class="card">
                        <div class="card-header">
                            <h4>Players by Manager</h4>
                        </div>
                        <div class="card-body" style="direction: ltr;">
                            <div class="row" style="margin-bottom: 12px;">
                                <?php foreach ([1, 2] as $i) { ?>
                                <div class="col-sm-6">
                                    <div style="display: flex; gap: 8px;">
                                        <select class="form-control pbm-mode" id="pbm-mode-<?php echo $i; ?>" style="max-width: 150px;">
                                            <option value="owned">Owned by</option>
                                            <option value="not">Not owned by</option>
                                        </select>
                                        <select class="form-control pbm-manager" id="pbm-manager-<?php echo $i; ?>">
                                            <option value="">Any manager</option>
                                            <?php
                                            $pbmNames = [];
                                            $pbmRes = query("SELECT DISTINCT manager FROM rosters ORDER BY manager");
                                            while ($pbmRow = fetch_array($pbmRes)) {
                                                $pbmNames[] = $pbmRow['manager'];
                                            }
                                            foreach ($pbmNames as $pbmName) {
                                                echo '<option value="'.htmlspecialchars($pbmName).'">'.htmlspecialchars($pbmName).'</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <table class="table table-striped nowrap" id="datatable-players-by-manager">
                                        <thead>
                                            <th>Player</th>
                                            <th>Position</th>
                                            <th>Managers</th>
                                            <th>Owned By</th>
                                            <th>Not Owned By</th>
                                            <th>Seasons</th>
                                            <th>Weeks</th>
                                            <th>Last Season</th>
                                        </thead>
                                        <tbody>
                                        <?php
                                        // Get all managers
                                        $managers = [];
                                        $result = query("SELECT DISTINCT manager FROM rosters");
                                        while ($row = fetch_array($result)) {
                                            $managers[] = $row['manager'];
                                        }
                                        $managerCount = count($managers);

                                        // Get all players, their seasons, managers, last season, positions, and weeks

                                        // Build alias map: canonical name => [all aliases]
                                        $aliasMap = [];
                                        $aliasLookup = [];
                                        $aliasResult = query("SELECT player, alias_1, alias_2, alias_3 FROM player_aliases");
                                        while ($row = fetch_array($aliasResult)) {
                                            $names = array_filter([$row['player'], $row['alias_1'], $row['alias_2'], $row['alias_3']]);
                                            foreach ($names as $name) {
                                                $aliasLookup[$name] = $row['player']; // map every alias to canonical
                                            }
                                            $aliasMap[$row['player']] = $names;
                                        }

                                        $players = [];
                                        $result = query("SELECT player, year, manager, position, week FROM rosters WHERE player != '(Empty)'");
                                        while ($row = fetch_array($result)) {
                                            $p = $row['player'];
                                            $canonical = isset($aliasLookup[$p]) ? $aliasLookup[$p] : $p;
                                            $y = $row['year'];
                                            $m = $row['manager'];
                                            $pos = $row['position'];
                                            $w = $row['week'];
                                            if (!isset($players[$canonical])) {
                                                $players[$canonical] = ['seasons' => [], 'managers' => [], 'positions' => [], 'last_season' => $y, 'weeks' => []];
                                            }
                                            if (!in_array($y, $players[$canonical]['seasons'])) {
                                                $players[$canonical]['seasons'][] = $y;
                                            }
                                            if (!in_array($m, $players[$canonical]['managers'])) {
                                                $players[$canonical]['managers'][] = $m;
                                            }
                                            if (!isset($players[$canonical]['positions'][$pos])) {
                                                $players[$canonical]['positions'][$pos] = 0;
                                            }
                                            $players[$canonical]['positions'][$pos]++;
                                            if ($y > $players[$canonical]['last_season']) {
                                                $players[$canonical]['last_season'] = $y;
                                            }
                                            // Track unique weeks (by year+week)
                                            $weekKey = $y.'-'.$w;
                                            if (!in_array($weekKey, $players[$canonical]['weeks'])) {
                                                $players[$canonical]['weeks'][] = $weekKey;
                                            }
                                        }

                                        // Sort: players owned by all managers at the top
                                        uasort($players, function($a, $b) use ($managerCount) {
                                            $aAll = count($a['managers']) === $managerCount ? 1 : 0;
                                            $bAll = count($b['managers']) === $managerCount ? 1 : 0;
                                            if ($aAll !== $bAll) return $bAll - $aAll;
                                            return count($b['managers']) - count($a['managers']);
                                        });

                                        foreach ($players as $player => $info) {
                                            // Most common position
                                            $pos = '';
                                            if (!empty($info['positions'])) {
                                                arsort($info['positions']);
                                                $pos = array_key_first($info['positions']);
                                            }
                                            
                                            // Sort managers alphabetically
                                            $ownedBy = $info['managers'];
                                            sort($ownedBy);
                                            $ownedByStr = implode(', ', $ownedBy);
                                            
                                            // Find managers who haven't owned this player
                                            $notOwnedBy = array_diff($managers, $info['managers']);
                                            sort($notOwnedBy);
                                            $notOwnedByStr = implode(', ', $notOwnedBy);
                                            
                                            echo '<tr>';
                                            echo '<td><a href="/players.php?player='.$player.'">'.$player.'</a></td>';
                                            echo '<td>'.$pos.'</td>';
                                            echo '<td>'.count($info['managers']).'</td>';
                                            echo '<td>'.$ownedByStr.'</td>';
                                            echo '<td>'.$notOwnedByStr.'</td>';
                                            echo '<td>'.count($info['seasons']).'</td>';
                                            echo '<td>'.count($info['weeks']).'</td>';
                                            echo '<td>'.$info['last_season'].'</td>';
                                            echo '</tr>';
                                        }
                                        ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row card-section" id="best-teams" style="display: none;">
                <div class="col-sm-12 table-padding">
                    <div class="card">
                        <div class="card-header">
                            <h4>Players on Best Teams</h4>
                            <small class="text-white">Active-lineup appearances on 1st or 2nd place teams, all-time</small>
                        </div>
                        <div class="card-body" style="direction: ltr;">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div style="overflow-x: auto;">
                                    <table class="table table-striped nowrap" id="datatable-best-teams">
                                        <thead>
                                            <th>Player</th>
                                            <th>Position</th>
                                            <th>Seasons in League</th>
                                            <th>1st Place Seasons</th>
                                            <th>2nd Place Seasons</th>
                                            <th>Total</th>
                                            <th>% of Career on Top Teams</th>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- All-Time Top Performers Tab -->
            <div class="row card-section" id="top-performers-all" style="display: none;">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 style="float: right">All-Time Top Weekly Performers</h4>
                        </div>
                        <div class="card-body" style="background: #fff; direction: ltr">
                            <div class="manager-filter-legend" id="at-manager-filter-btns">
                                <?php
                                $managerResult2 = query("SELECT id, name FROM managers ORDER BY name");
                                while ($managerRow2 = fetch_array($managerResult2)) {
                                    $mid2   = $managerRow2['id'];
                                    $mname2 = htmlspecialchars($managerRow2['name']);
                                    $color2 = $managerColors[$mid2] ?? '#9c68d9';
                                    echo '<span class="manager-chip" data-mid="' . $mid2 . '" data-manager="' . $mname2 . '" style="background:' . $color2 . ';">' . $mname2 . '</span>';
                                }
                                ?>
                            </div>
                            <table class="stripe nowrap row-border order-column full-width" id="datatable-allTimeBestWeek">
                                <thead>
                                    <tr>
                                        <th>Week</th>
                                        <?php foreach ($allTimeCols as $pos) {
                                            echo '<th>Top ' . htmlspecialchars($pos) . '</th>';
                                        } ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allTimeBestWeek as $week => $spots) { ?>
                                        <tr>
                                            <td><?php echo $week; ?></td>
                                            <?php foreach ($allTimeCols as $pos) {
                                                $stuff = isset($spots[$pos]) ? $spots[$pos] : ['manager'=>'','player'=>'','points'=>'','year'=>''];
                                                if (empty($stuff['manager'])) {
                                                    echo '<td></td>';
                                                } else { ?>
                                                    <td data-order="<?php echo $stuff['points']; ?>">
                                                        <strong data-manager="<?php echo htmlspecialchars($stuff['manager']); ?>"><?php echo htmlspecialchars($stuff['manager']); ?></strong><br />
                                                        <?php echo htmlspecialchars($stuff['player']); ?><br />
                                                        <i><?php echo $stuff['points'] . ' pts (' . $stuff['year'] . ')'; ?></i>
                                                    </td>
                                                <?php }
                                            } ?>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Free Agents Tab -->
            <div class="row card-section" id="free-agents" style="display: none;">
                <div class="col-sm-12 col-md-6 table-padding">
                    <div class="card">
                        <div class="card-header">
                            <h4>Top Free Agents</h4>
                        </div>
                        <div class="card-body" style="direction: ltr;">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table class="table table-striped nowrap table-responsive" id="datatable-freeAgents">
                                        <thead>
                                            <th>Year</th>
                                            <th>Player</th>
                                            <th>Position</th>
                                            <th>Team</th>
                                            <th>Manager</th>
                                            <th>Points</th>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- NFL Teams Tab -->
            <div class="row card-section" id="nfl-teams" style="display: none;">
                <div class="col-sm-12 table-padding">
                    <div class="card">
                        <div class="card-header">
                            <h4>NFL Teams by Manager</h4>
                            <small class="text-white">Unique players rostered from each NFL team, all-time</small>
                        </div>
                        <div class="card-body" style="direction: ltr;">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table class="table table-striped nowrap" id="datatable-nfl-teams">
                                        <thead>
                                            <tr>
                                                <th>NFL Team</th>
                                                <?php
                                                // Get all managers
                                                $managers = [];
                                                $result = query("SELECT DISTINCT manager FROM rosters");
                                                while ($row = fetch_array($result)) {
                                                    $managers[] = $row['manager'];
                                                }
                                                sort($managers);
                                                foreach ($managers as $manager) {
                                                    echo '<th>' . htmlspecialchars($manager) . '</th>';
                                                }
                                                ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Get all teams
                                            $teams = [];
                                            $result = query("SELECT DISTINCT team FROM rosters WHERE team IS NOT NULL AND team != '' ORDER BY team");
                                            while ($row = fetch_array($result)) {
                                                $teams[] = $row['team'];
                                            }

                                            // Get counts: team => manager => count
                                            $counts = [];
                                            $result = query("SELECT team, manager, COUNT(DISTINCT player) as player_count FROM rosters WHERE team IS NOT NULL AND team != '' GROUP BY team, manager");
                                            while ($row = fetch_array($result)) {
                                                $counts[$row['team']][$row['manager']] = $row['player_count'];
                                            }

                                            foreach ($teams as $team) {
                                                echo '<tr>';
                                                echo '<td>' . htmlspecialchars($team) . '</td>';
                                                // Collect all values for this row
                                                $rowVals = [];
                                                foreach ($managers as $manager) {
                                                    $rowVals[] = isset($counts[$team][$manager]) ? $counts[$team][$manager] : 0;
                                                }
                                                $min = min($rowVals);
                                                $max = max($rowVals);
                                                foreach ($managers as $i => $manager) {
                                                    $val = $rowVals[$i];
                                                    $class = '';
                                                    if ($val === $min && $min !== $max) $class = 'nfl-low';
                                                    if ($val === $max && $min !== $max) $class = 'nfl-high';
                                                    echo '<td'.($class ? ' class="'.$class.'"' : '').'>' . $val . '</td>';
                                                }
                                                echo '</tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 table-padding">
                    <div class="card">
                        <div class="card-header">
                            <h4>Points by Team</h4>
                        </div>
                        <div class="card-body" style="direction: ltr;">
                            <table class="table table-striped nowrap" id="datatable-nfl-team-detail">
                                <thead>
                                    <tr>
                                        <th>Year</th>
                                        <th>Manager</th>
                                        <th>NFL Team</th>
                                        <th>Players</th>
                                        <th>Points</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $result = query("SELECT year, manager, team,
                                        COUNT(DISTINCT player) as players,
                                        ROUND(SUM(points), 2) as points
                                        FROM rosters
                                        WHERE team IS NOT NULL AND team != ''
                                        AND roster_spot NOT IN ('IR','BN')
                                        GROUP BY year, manager, team
                                        ORDER BY year DESC, manager, team");
                                    while ($row = fetch_array($result)) {
                                        echo '<tr>';
                                        echo '<td>' . $row['year'] . '</td>';
                                        echo '<td>' . htmlspecialchars($row['manager']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['team']) . '</td>';
                                        echo '<td>' . $row['players'] . '</td>';
                                        echo '<td>' . $row['points'] . '</td>';
                                        echo '</tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    
    .card-section { margin-bottom: 20px; }
    input[type="text"] {
        width: 100%
    }
    .nfl-low {
        background: #ffeaea !important;
    }
    .nfl-high {
        background: #eaffea !important;
    }
    #datatable-best-teams td:first-child,
    #datatable-best-teams th:first-child {
        white-space: nowrap !important;
    }
</style>

<?php include 'footer.php'; ?>

<script type="text/javascript">
    function showCard(cardId, setActive) {
        // Hide all card-sections
        $('.card-section').hide();
        // Show the selected card-section
        $('#' + cardId).show();
        if (setActive) {
            // Remove active from all tab buttons
            $('.tab-button').removeClass('active');
            // Add active to the clicked tab
            $('#' + cardId + '-tab').addClass('active');
        }
    }

    $(document).ready(function() {
        // Show the tab from the URL hash (e.g. players.php#best-teams) if valid, else default to All Players
        var hashTab = window.location.hash.substring(1);
        if (hashTab && document.getElementById(hashTab)) {
            showCard(hashTab, true);
        } else {
            showCard('all-players', true);
        }


        var pbmTable = $('#datatable-players-by-manager').DataTable({
            pageLength: 25,
            order: [[2, "desc"]]
        });

        // Owned by / Not owned by filters (columns 3 = Owned By, 4 = Not Owned By)
        $.fn.dataTable.ext.search.push(function(settings, data) {
            if (settings.nTable.id !== 'datatable-players-by-manager') return true;
            var owned = data[3] ? data[3].split(', ') : [];
            var notOwned = data[4] ? data[4].split(', ') : [];
            for (var i = 1; i <= 2; i++) {
                var m = $('#pbm-manager-' + i).val();
                if (!m) continue;
                var list = $('#pbm-mode-' + i).val() === 'owned' ? owned : notOwned;
                if (list.indexOf(m) === -1) return false;
            }
            return true;
        });
        $('.pbm-manager, .pbm-mode').on('change', function() { pbmTable.draw(); });

        let playerFilter = <?php echo isset($_GET['player']) ? "'".$_GET['player']."'" : 'null'; ?>;

        function format ( rowData ) {
            var div = $('<div/>')
                .addClass( 'loading' )
                .text( 'Loading...' );

            $.ajax( {
                url: '/dataLookup.php',
                data: {
                    dataType: 'player-info',
                    player: rowData.player,
                    year: rowData.year
                },
                dataType: 'json',
                success: function (data) {
                    let count = 1;
                    const table = document.createElement("table");
                    const thead = document.createElement("thead");
                    const tbody = document.createElement("tbody");
                    for (const row of data) {
                        if (count == 1) {
                            for (const key of Object.keys(row)) {
                                const th = document.createElement("th");
                                th.textContent = key.charAt(0).toUpperCase() + key.slice(1);
                                thead.appendChild(th);
                            }
                            table.appendChild(thead);
                        }
                        const tr = document.createElement("tr");
                        for (const key of Object.keys(row)) {
                            const td = document.createElement("td");
                            td.textContent = row[key];
                            tr.appendChild(td);
                        }
                        tbody.appendChild(tr);
                        count++;
                    }
                    table.appendChild(tbody);
                    div.removeClass('loading');
                    div.text('');
                    div.append(table);
                    // Removed DataTable initialization for child table to avoid column count warning
                }
            } );

            return div; 
        }

        var table = $('#datatable-players').DataTable({
            pageLength: 10,
            ajax: {
                url: 'dataLookup.php',
                data: {
                    dataType: 'all-players'
                }
            },
            columns: [
                {
                    className: 'dt-control',
                    orderable: false,
                    data: null,
                    defaultContent: '<i class="icon-plus"></i>'
                },
                { data: "player" },
                { data: "points" },
                { data: "seasons" },
                { 
                    data: null,
                    render: function(data, type, row) {
                        if (row.seasons && row.seasons > 0) {
                            return (row.points / row.seasons).toFixed(1);
                        } else {
                            return '';
                        }
                    },
                    title: "Points Per Season"
                }
            ],
            order: [
                [2, "desc"]
            ]
        });

        if (playerFilter) {
            table.search(playerFilter).draw();
        }

        // Add event listener for opening and closing details
        table.on('click', 'td.dt-control', function (e) {
            let tr = e.target.closest('tr');
            let row = table.row(tr);
        
            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
            }
            else {
                // Open this row
                row.child(format(row.data())).show();
            }
        });

        var currentSeasonsPosition = '';
        var currentWeeksPosition = '';

        var playerSeasons = $('#datatable-playerSeasons').DataTable({
            pageLength: 10,
            order: [[6, "desc"]],
            ajax: {
                url: 'dataLookup.php',
                data: function() {
                    return { dataType: 'top-player-seasons', position: currentSeasonsPosition };
                }
            },
            columns: [
                { data: 'year' },
                { data: 'man', render: function(data) {
                    return '<a href="/profile.php?id=' + data + '">' + data + '</a>';
                }},
                { data: 'year', orderable: false, searchable: false, render: function(data, type, row) {
                    return '<a href="/rosters.php?year=' + row.year + '&week=1&manager=' + row.man + '"><i class="icon-clipboard"></i></a>' +
                           '&nbsp;&nbsp;&nbsp;<a href="/draft.php?year=' + row.year + '&manager=' + row.man + '"><i class="icon-table"></i></a>';
                }},
                { data: 'player', render: function(data) {
                    return '<a href="/players.php?player=' + data + '">' + data + '</a>';
                }},
                { data: 'team' },
                { data: 'position' },
                { data: 'points' }
            ]
        });

        var playerWeeks = $('#datatable-playerWeeks').DataTable({
            pageLength: 10,
            order: [[7, "desc"]],
            ajax: {
                url: 'dataLookup.php',
                data: function() {
                    return { dataType: 'top-player-weeks', position: currentWeeksPosition };
                }
            },
            columns: [
                { data: 'year' },
                { data: 'week' },
                { data: 'man', render: function(data) {
                    return '<a href="/profile.php?id=' + data + '">' + data + '</a>';
                }},
                { data: 'week', orderable: false, searchable: false, render: function(data, type, row) {
                    return '<a href="/rosters.php?year=' + row.year + '&week=' + row.week + '&manager=' + row.man + '"><i class="icon-clipboard"></i></a>';
                }},
                { data: 'player', render: function(data) {
                    return '<a href="/players.php?player=' + data + '">' + data + '</a>';
                }},
                { data: 'team' },
                { data: 'position' },
                { data: 'points' }
            ]
        });

        $('#weeks-filter-btns a').click(function () {
            currentWeeksPosition = $(this).text().trim();
            playerWeeks.ajax.reload();
        });

        $('#weeks-show-all').click(function () {
            currentWeeksPosition = '';
            playerWeeks.ajax.reload();
        });

        $('#seasons-filter-btns a').click(function () {
            currentSeasonsPosition = $(this).text().trim();
            playerSeasons.ajax.reload();
        });

        $('#seasons-show-all').click(function () {
            currentSeasonsPosition = '';
            playerSeasons.ajax.reload();
        });

        $('#datatable-allTimeBestWeek').DataTable({
            searching: false,
            paging: false,
            info: false,
            scrollX: "100%",
            scrollCollapse: true,
            fixedColumns: {
                left: 1
            },
            order: [[0, "asc"]]
        });

        (function() {
            var activeManagerAT = null;
            var managerColorsAT = <?php echo json_encode($managerColors); ?>;

            function hexToRgbaAT(hex, alpha) {
                var m = /^#?([0-9a-f]{6})$/i.exec(hex.trim());
                if (!m) return 'rgba(46,184,46,' + alpha + ')';
                var n = parseInt(m[1], 16);
                return 'rgba(' + ((n >> 16) & 255) + ',' + ((n >> 8) & 255) + ',' + (n & 255) + ',' + alpha + ')';
            }

            function applyHighlightAT(manager, mid) {
                var hlColor = hexToRgbaAT(managerColorsAT[mid] || '#9c68d9', 0.45);
                $('#datatable-allTimeBestWeek tbody strong[data-manager]').each(function() {
                    var td = $(this).closest('td')[0];
                    if (!td) return;
                    if ($(this).attr('data-manager') === manager) {
                        td.style.setProperty('background-color', hlColor, 'important');
                        td.style.removeProperty('opacity');
                    } else {
                        td.style.removeProperty('background-color');
                        td.style.setProperty('opacity', '0.25');
                    }
                });
            }

            function clearHighlightAT() {
                $('#datatable-allTimeBestWeek tbody strong[data-manager]').each(function() {
                    var td = $(this).closest('td')[0];
                    if (td) {
                        td.style.removeProperty('background-color');
                        td.style.removeProperty('opacity');
                    }
                });
                activeManagerAT = null;
                document.querySelectorAll('#at-manager-filter-btns .manager-chip').forEach(function(c) {
                    c.classList.remove('selected', 'faded');
                });
            }

            $(document).on('click', '#at-manager-filter-btns .manager-chip', function() {
                var manager = $(this).data('manager');
                var mid = parseInt($(this).data('mid'), 10);
                if (activeManagerAT === manager) {
                    clearHighlightAT();
                    return;
                }
                activeManagerAT = manager;
                document.querySelectorAll('#at-manager-filter-btns .manager-chip').forEach(function(c) {
                    var isSelf = c.dataset.manager === manager;
                    c.classList.toggle('selected', isSelf);
                    c.classList.toggle('faded', !isSelf);
                });
                applyHighlightAT(manager, mid);
            });
        })();

        $('#datatable-freeAgents').DataTable({
            pageLength: 25,
            order: [[5, "desc"]],
            ajax: {
                url: 'dataLookup.php',
                data: { dataType: 'free-agents' }
            },
            columns: [
                { data: 'year' },
                { data: 'player', render: function(data) {
                    return '<a href="/players.php?player=' + data + '">' + data + '</a>';
                }},
                { data: 'position' },
                { data: 'team' },
                { data: 'manager', render: function(data) {
                    return '<a href="/profile.php?id=' + data + '">' + data + '</a>';
                }},
                { data: 'points' }
            ]
        });

        $('#datatable-best-teams').DataTable({
            pageLength: 25,
            order: [[6, "desc"]],
            ajax: {
                url: 'dataLookup.php',
                data: { dataType: 'best-teams-players' }
            },
            columns: [
                { data: 'player', render: function(data) {
                    return '<a href="/players.php?player=' + data + '">' + data + '</a>';
                }},
                { data: 'position' },
                { data: 'seasons' },
                { data: 'first' },
                { data: 'second' },
                { data: 'total' },
                { data: 'pct', render: function(data) {
                    return data + '%';
                }}
            ]
        });

        $('#datatable-nfl-teams').DataTable({
            pageLength: 10,
            order: [[0, "asc"]]
        });

        $('#datatable-nfl-team-detail').DataTable({
            pageLength: 10,
            order: [[4, "desc"]]
        });
    });
</script>