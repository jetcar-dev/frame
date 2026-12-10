@php
    $render = fn ($source, $row) => new \Illuminate\Support\HtmlString(\Illuminate\View\Compilers\BladeCompiler::render($source, $row));
    $copyId = fn ($value) => $render('<span class="demo-team-id">
        <x-jds::button variant="ghost" size="sm" is-icon-only aria-label="{{ $value }} 복사" data-worker-copy="{{ $value }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16" class="size-3"><path fill="currentColor" fill-rule="evenodd" d="M12 2.5H8A1.5 1.5 0 0 0 6.5 4v1H8a3 3 0 0 1 3 3v1.5h1A1.5 1.5 0 0 0 13.5 8V4A1.5 1.5 0 0 0 12 2.5M11 11h1a3 3 0 0 0 3-3V4a3 3 0 0 0-3-3H8a3 3 0 0 0-3 3v1H4a3 3 0 0 0-3 3v4a3 3 0 0 0 3 3h4a3 3 0 0 0 3-3zM4 6.5h4A1.5 1.5 0 0 1 9.5 8v4A1.5 1.5 0 0 1 8 13.5H4A1.5 1.5 0 0 1 2.5 12V8A1.5 1.5 0 0 1 4 6.5" clip-rule="evenodd"></path></svg>
        </x-jds::button><span>{{ $value }}</span></span>', ['value'=>$value]);
    $columns = [
        ['id'=>'worker','header'=>'Worker ID','isRowHeader'=>true,'allowsSorting'=>true,'width'=>100,'cell'=>fn ($row) => $copyId($row['worker'])],
        ['id'=>'external','header'=>'External Worker ID','allowsSorting'=>true,'width'=>160,'cell'=>fn ($row) => $copyId($row['external'])],
        ['id'=>'member','header'=>'Member','allowsSorting'=>true,'width'=>220,'pinned'=>'start',
            'cell'=>fn ($row) => $render('<span class="demo-team-person">
                <x-jds::avatar size="sm"><x-jds::avatar.fallback>{{ $initials }}</x-jds::avatar.fallback></x-jds::avatar>
                <span><strong>{{ $member }}</strong><small>{{ $email }}</small></span>
            </span>', $row)],
        ['id'=>'country','header'=>'Country','width'=>140,'allowsSorting'=>true,'cell'=>fn ($row) => $render(
            '<span class="demo-team-country"><img src="https://flagcdn.com/h20/{{ $countryCode }}.png" width="20" height="14" alt="{{ $country }}"><span>{{ $country }}</span></span>', $row)],
        ['id'=>'role','header'=>'Role','width'=>140,'allowsSorting'=>true],
        ['id'=>'workerType','header'=>'Worker Type','width'=>110,'allowsSorting'=>true,'cellClass'=>'demo-team-worker-type'],
        ['id'=>'status','header'=>'Status','width'=>100,'allowsSorting'=>true,'cellClass'=>'demo-team-status',
            'cell'=>fn ($row) => $render('<x-jds::chip variant="soft" size="sm" :color="$color">{{ $status }}</x-jds::chip>',
                $row + ['color'=>['Active'=>'success','Inactive'=>'danger','Vacation'=>'warning'][$row['status']]])],
        ['id'=>'since','header'=>'Start Date','width'=>150,'allowsSorting'=>true,
            'cell'=>fn ($row) => date('F j, Y', strtotime($row['since']))],
        ['id'=>'team','header'=>'Teams','width'=>260,'cell'=>fn ($row) => $render(
            '<span class="demo-team-tags">@foreach (explode("|", $team) as $tag)<x-jds::chip variant="secondary" size="sm">{{ $tag }}</x-jds::chip>@endforeach</span>', $row)],
        ['id'=>'action','header'=>new \Illuminate\Support\HtmlString('<span class="jds-data-grid__status">작업</span>'),'width'=>50,'pinned'=>'end',
            'cell'=>fn ($row) => $render('<x-jds::button variant="tertiary" size="sm" is-icon-only aria-label="{{ $member }} 상세 정보" data-worker-detail="{{ $member }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 4.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3M9.5 8a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m0 5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0" clip-rule="evenodd"></path></svg>
            </x-jds::button>', $row)],
    ];
    $members = <<<'ROWS'
WRK-7293027|EXT-O65TY0GW|AC|Aaron Carter|aaron.carter@example.com|ca|Canada|Software Engineer|Contractor|Inactive|September 16, 2025|Product
WRK-9145881|EXT-IJWM67YO|AJ|Alice Johnson|alice.johnson@example.com|kr|South Korea|Network Administrator|Contractor|Active|May 5, 2025|Product,Engineering,Design,+1
WRK-4113931|EXT-VWXGQ2YR|AJ|Alice Johnson|alice.johnson@example.com|gb|United Kingdom|Technical Support Specialist|Employee|Active|July 12, 2025|Product,Engineering,Design,+2
WRK-2903436|EXT-GB2GA8CY|AJ|Alice Johnson|alice.johnson@example.com|us|United States|Operations Coordinator|Contractor|Vacation|April 14, 2025|Product,Engineering,Design
WRK-9738309|EXT-62IGY3A9|AJ|Alice Johnson|alice.johnson@example.com|br|Brazil|Accountant|Employee|Vacation|January 14, 2025|Product
WRK-9876926|EXT-CCSPUX9O|AJ|Alice Johnson|alice.johnson@example.com|jp|Japan|Graphic Designer|Contractor|Inactive|April 11, 2026|Product,Engineering,Design,+1
WRK-8979921|EXT-TRXKAG0G|BB|Bella Brown|bella.brown@example.com|in|India|Technical Support Specialist|Employee|Active|April 23, 2026|Product,Engineering
WRK-8443933|EXT-B3M1WFOO|BB|Bella Brown|bella.brown@example.com|cn|China|QA Tester|Contractor|Active|June 17, 2025|Product,Engineering,Design,+1
WRK-2672673|EXT-9H1WJGWE|BB|Bella Brown|bella.brown@example.com|au|Australia|Operations Coordinator|Contractor|Vacation|January 6, 2026|Product,Engineering,Design,+2
WRK-4313540|EXT-45G6B6NL|BS|Bob Smith|bob.smith@example.com|au|Australia|Environmental Scientist|Contractor|Vacation|February 9, 2025|Other,Management,Support
WRK-3643120|EXT-7JHXYISG|BS|Bob Smith|bob.smith@example.com|mx|Mexico|Data Analyst|Contractor|Inactive|October 10, 2025|Other
WRK-3093888|EXT-NTG02M3F|BS|Bob Smith|bob.smith@example.com|fr|France|Content Writer|Contractor|Inactive|July 29, 2025|Product,Engineering,Design
WRK-9695157|EXT-X1R4K9PK|CB|Carter Black|carter.black@example.com|cn|China|Sales Executive|Contractor|Inactive|March 4, 2026|Product
WRK-1033141|EXT-8KX9UY7W|CB|Carter Black|carter.black@example.com|gb|United Kingdom|Project Manager|Employee|Active|April 3, 2026|Product,Engineering,Design,+1
WRK-5176351|EXT-3B5WIU82|CB|Charlie Brown|charlie.brown@example.com|ar|Argentina|Project Manager|Employee|Active|June 10, 2025|Product,Engineering,Design,+1
WRK-6435448|EXT-XE3AMMRR|CB|Charlie Brown|charlie.brown@example.com|pt|Portugal|Business Analyst|Employee|Inactive|March 13, 2025|Other,Management,Support,+1
WRK-8141830|EXT-S0TVF9UV|CB|Charlie Brown|charlie.brown@example.com|kr|South Korea|UX/UI Designer|Employee|Inactive|January 5, 2025|Other,Management,Support,+2
WRK-3705001|EXT-OTTTUFHR|DC|Daisy Clark|daisy.clark@example.com|br|Brazil|Social Media Manager|Employee|Inactive|April 2, 2025|Product,Engineering
WRK-2076064|EXT-5DCJKYYG|DC|Daisy Clark|daisy.clark@example.com|ca|Canada|Customer Service Representative|Employee|Vacation|March 24, 2025|Product
WRK-6988777|EXT-JGZ3Y7HU|DW|David Wilson|david.wilson@example.com|gb|United Kingdom|Network Administrator|Contractor|Active|February 21, 2026|Other,Management
WRK-1662012|EXT-RRCW3WEJ|EH|Ethan Hunt|ethan.hunt@example.com|in|India|Project Manager|Employee|Inactive|August 14, 2025|Other
WRK-5259170|EXT-31XKL3KW|EH|Ethan Hunt|ethan.hunt@example.com|jp|Japan|Marketing Specialist|Employee|Vacation|March 19, 2026|Product,Engineering,Design,+2
WRK-8237442|EXT-8ZDAURJ7|EH|Ethan Hunt|ethan.hunt@example.com|in|India|Accountant|Employee|Vacation|September 29, 2025|Product
WRK-9071507|EXT-WX4UQZM8|EH|Ethan Hunt|ethan.hunt@example.com|es|Spain|Marketing Specialist|Contractor|Active|November 30, 2025|Product,Engineering
WRK-2649107|EXT-8L8CJU0N|EM|Eve Martinez|eve.martinez@example.com|de|Germany|Software Engineer|Contractor|Inactive|March 31, 2026|Other,Management,Support,+1
WRK-8703868|EXT-W7HBGGEI|EM|Eve Martinez|eve.martinez@example.com|br|Brazil|Project Manager|Contractor|Active|August 21, 2025|Product,Engineering
WRK-5575439|EXT-6YPLNADL|FT|Frank Thompson|frank.thompson@example.com|au|Australia|Data Analyst|Contractor|Active|April 25, 2025|Product,Engineering,Design,+2
WRK-4815076|EXT-56ERKR7W|FT|Frank Thompson|frank.thompson@example.com|kr|South Korea|Network Administrator|Employee|Active|January 25, 2026|Other,Management,Support,+1
WRK-1133930|EXT-KBXUR8WW|GG|Grace Garcia|grace.garcia@example.com|kr|South Korea|Graphic Designer|Employee|Vacation|December 15, 2025|Other
WRK-9338548|EXT-VBLW8P6V|GG|Grace Garcia|grace.garcia@example.com|us|United States|Web Developer|Contractor|Active|February 2, 2026|Product,Engineering,Design,+1
WRK-2903228|EXT-X2IR0AKA|HL|Hannah Lee|hannah.lee@example.com|gb|United Kingdom|Operations Coordinator|Employee|Inactive|April 18, 2026|Product,Engineering,Design,+2
WRK-6824481|EXT-Z2PIAFHR|HK|Harper Knight|harper.knight@example.com|fr|France|Accountant|Contractor|Vacation|August 31, 2025|Product,Engineering,Design,+2
WRK-6296884|EXT-2FHHJDHH|HK|Harper Knight|harper.knight@example.com|ca|Canada|Project Manager|Employee|Inactive|November 4, 2025|Other,Management,Support
WRK-2395592|EXT-9DDHEXQN|IA|Isaac Anderson|isaac.anderson@example.com|au|Australia|Network Administrator|Contractor|Inactive|April 8, 2025|Other
WRK-7011908|EXT-0GYOC2PC|IA|Isaac Anderson|isaac.anderson@example.com|cn|China|HR Manager|Employee|Active|July 12, 2025|Product,Engineering,Design,+2
WRK-3263516|EXT-KC5KI95R|IL|Ivy Lane|ivy.lane@example.com|us|United States|Accountant|Employee|Active|July 9, 2025|Product,Engineering,Design,+1
WRK-8973398|EXT-6QCL73HI|IL|Ivy Lane|ivy.lane@example.com|ca|Canada|QA Tester|Employee|Inactive|March 29, 2026|Product
WRK-4409428|EXT-7EX11YC3|IL|Ivy Lane|ivy.lane@example.com|us|United States|Content Writer|Employee|Inactive|February 27, 2025|Product
WRK-6967357|EXT-FAHLYVW6|JF|Jack Frost|jack.frost@example.com|jp|Japan|UX/UI Designer|Contractor|Active|May 22, 2025|Other,Management,Support,+2
WRK-6997758|EXT-B6S42JGN|JR|Julia Roberts|julia.roberts@example.com|fr|France|Social Media Manager|Contractor|Active|August 16, 2025|Other,Management
WRK-6988522|EXT-W2PSIQU1|JR|Julia Roberts|julia.roberts@example.com|gb|United Kingdom|Content Writer|Employee|Inactive|February 12, 2025|Other,Management,Support,+1
WRK-3922940|EXT-CS5O9CLF|JR|Julia Roberts|julia.roberts@example.com|es|Spain|Marketing Specialist|Contractor|Vacation|May 22, 2025|Product
WRK-6831472|EXT-HMX81OOK|JR|Julia Roberts|julia.roberts@example.com|kr|South Korea|Business Analyst|Employee|Vacation|April 19, 2026|Other,Management,Support,+1
WRK-2812187|EXT-BRXV4RCK|JR|Julia Roberts|julia.roberts@example.com|jp|Japan|Sales Executive|Employee|Active|December 12, 2025|Other
WRK-7388632|EXT-1UDCAQ2V|KR|Kylie Reed|kylie.reed@example.com|ca|Canada|Environmental Scientist|Contractor|Vacation|March 9, 2026|Other,Management
WRK-2691182|EXT-BWGTFFQ6|KR|Kylie Reed|kylie.reed@example.com|pt|Portugal|Marketing Specialist|Contractor|Active|December 7, 2025|Other,Management,Support
WRK-4407816|EXT-HH50L39E|KR|Kylie Reed|kylie.reed@example.com|gb|United Kingdom|Supply Chain Analyst|Contractor|Vacation|October 20, 2025|Product,Engineering
WRK-4618929|EXT-2YH0ZLVH|KR|Kylie Reed|kylie.reed@example.com|us|United States|Network Administrator|Contractor|Vacation|October 2, 2025|Other
WRK-5396137|EXT-8G57JXGR|LW|Liam Williams|liam.williams@example.com|gb|United Kingdom|Content Writer|Contractor|Active|April 27, 2025|Product,Engineering,Design,+1
WRK-4281912|EXT-PKTYJUKP|LW|Liam Williams|liam.williams@example.com|pt|Portugal|Software Engineer|Contractor|Inactive|October 9, 2025|Product
WRK-8277706|EXT-I7RDODIY|LW|Liam Williams|liam.williams@example.com|us|United States|Web Developer|Contractor|Vacation|April 15, 2026|Other,Management,Support,+1
WRK-3349676|EXT-IWK8CKPW|ML|Marcus Lopez|marcus.lopez@example.com|ar|Argentina|Environmental Scientist|Employee|Active|November 17, 2025|Other,Management
WRK-5846467|EXT-00DZ1FXR|MW|Mia White|mia.white@example.com|br|Brazil|Product Manager|Contractor|Inactive|November 19, 2025|Product,Engineering,Design,+2
WRK-1084296|EXT-A1SYMZNG|MW|Mia White|mia.white@example.com|au|Australia|Environmental Scientist|Contractor|Vacation|November 17, 2025|Other,Management,Support,+1
WRK-4867808|EXT-3T7YQISJ|MW|Mia White|mia.white@example.com|br|Brazil|Data Analyst|Employee|Active|December 3, 2025|Product,Engineering
WRK-4923204|EXT-8Z9RUXFD|MS|Molly Shaw|molly.shaw@example.com|es|Spain|Web Developer|Employee|Active|September 30, 2025|Product
WRK-6588957|EXT-74XEAX15|MS|Molly Shaw|molly.shaw@example.com|br|Brazil|UX/UI Designer|Employee|Vacation|April 21, 2025|Product,Engineering,Design,+1
WRK-4167457|EXT-N3L2VCZC|NF|Nathan Ford|nathan.ford@example.com|br|Brazil|Software Engineer|Contractor|Inactive|January 5, 2026|Product,Engineering,Design
WRK-6763923|EXT-TOFSQAVJ|NF|Nathan Ford|nathan.ford@example.com|ca|Canada|Web Developer|Contractor|Inactive|April 29, 2026|Other,Management,Support
WRK-8859816|EXT-3UGW8EVN|NH|Noah Harris|noah.harris@example.com|ar|Argentina|Software Engineer|Contractor|Vacation|May 2, 2025|Other
WRK-4053734|EXT-EK7XY2BQ|NH|Noah Harris|noah.harris@example.com|cn|China|Graphic Designer|Employee|Active|April 1, 2025|Other
WRK-5631141|EXT-XTQ1N2VM|NH|Noah Harris|noah.harris@example.com|mx|Mexico|Customer Service Representative|Contractor|Inactive|March 25, 2026|Other,Management,Support,+1
WRK-5690729|EXT-4DZ7DAQU|NH|Noah Harris|noah.harris@example.com|gb|United Kingdom|Accountant|Contractor|Active|May 10, 2026|Product,Engineering,Design
WRK-8056549|EXT-WTHDH8GK|OS|Oliver Stone|oliver.stone@example.com|au|Australia|Technical Support Specialist|Employee|Vacation|April 28, 2025|Product
WRK-5304786|EXT-I7LRR6SH|OM|Olivia Martin|olivia.martin@example.com|jp|Japan|Graphic Designer|Contractor|Vacation|March 6, 2025|Other,Management
WRK-3299634|EXT-4FCRS50S|PC|Penelope Cruz|penelope.cruz@example.com|ca|Canada|Web Developer|Contractor|Vacation|January 21, 2025|Product,Engineering,Design,+1
WRK-7927703|EXT-1CEPYL8M|PC|Penelope Cruz|penelope.cruz@example.com|pt|Portugal|Sales Executive|Contractor|Active|May 11, 2025|Other,Management,Support,+2
WRK-4241885|EXT-07V27VO5|PC|Penelope Cruz|penelope.cruz@example.com|br|Brazil|Operations Coordinator|Contractor|Active|April 2, 2025|Other,Management,Support,+1
WRK-8313777|EXT-138KY602|PC|Penelope Cruz|penelope.cruz@example.com|us|United States|Product Manager|Contractor|Active|April 15, 2026|Product,Engineering,Design
WRK-8797689|EXT-ZCOQA5O8|QT|Quinn Taylor|quinn.taylor@example.com|ca|Canada|Product Manager|Contractor|Active|November 5, 2025|Other
WRK-8184834|EXT-44WBUFZL|RF|Ruby Fox|ruby.fox@example.com|ca|Canada|Product Manager|Contractor|Inactive|September 5, 2025|Other,Management
WRK-4156839|EXT-AGL0RK5E|RF|Ruby Fox|ruby.fox@example.com|cn|China|Accountant|Contractor|Active|April 19, 2026|Product,Engineering,Design,+2
WRK-5450994|EXT-UWI5IWWC|RM|Ryan Moore|ryan.moore@example.com|jp|Japan|Data Analyst|Contractor|Active|September 18, 2025|Product,Engineering,Design,+1
WRK-7833556|EXT-82BQKDX6|SM|Sarah Miles|sarah.miles@example.com|ar|Argentina|Environmental Scientist|Employee|Vacation|February 28, 2025|Other,Management,Support
WRK-8325255|EXT-LF51X0JV|SM|Sarah Miles|sarah.miles@example.com|fr|France|Product Manager|Employee|Active|November 14, 2025|Other,Management,Support
WRK-8495370|EXT-US6VPCKF|SD|Sophia Davis|sophia.davis@example.com|au|Australia|Supply Chain Analyst|Employee|Active|September 22, 2025|Other,Management
WRK-5808820|EXT-GMWANNPC|SD|Sophia Davis|sophia.davis@example.com|gb|United Kingdom|Data Analyst|Contractor|Inactive|January 16, 2025|Product,Engineering,Design
WRK-7741845|EXT-480NG6VN|SD|Sophia Davis|sophia.davis@example.com|ar|Argentina|Technical Support Specialist|Contractor|Vacation|November 4, 2025|Product,Engineering,Design,+1
WRK-6314670|EXT-XLJ538M3|TS|Travis Shaw|travis.shaw@example.com|jp|Japan|Data Analyst|Employee|Inactive|May 10, 2026|Other,Management,Support,+2
WRK-2552144|EXT-9HZ5OCBE|TS|Travis Shaw|travis.shaw@example.com|br|Brazil|Data Analyst|Employee|Inactive|March 29, 2026|Other,Management,Support,+2
WRK-6527378|EXT-H6OSK79J|TS|Travis Shaw|travis.shaw@example.com|au|Australia|Logistics Manager|Contractor|Vacation|February 1, 2025|Product,Engineering,Design,+2
WRK-6663599|EXT-PJR59AMU|UT|Uma Thomas|uma.thomas@example.com|au|Australia|Project Manager|Contractor|Inactive|April 7, 2025|Product,Engineering,Design
WRK-3977900|EXT-85D76JC4|UT|Uma Thomas|uma.thomas@example.com|gb|United Kingdom|Marketing Specialist|Employee|Active|June 16, 2025|Other,Management,Support,+1
WRK-7441463|EXT-433WQII4|UM|Ursula Major|ursula.major@example.com|us|United States|Customer Service Representative|Contractor|Active|April 24, 2025|Product,Engineering,Design,+2
WRK-5676615|EXT-9DDZKX83|UM|Ursula Major|ursula.major@example.com|de|Germany|UX/UI Designer|Employee|Vacation|July 26, 2025|Product
WRK-8236741|EXT-6VNEDMGG|VM|Vera Mindy|vera.mindy@example.com|ca|Canada|Operations Coordinator|Employee|Active|March 31, 2025|Product,Engineering,Design
WRK-2464555|EXT-GGVVPRYP|VM|Vera Mindy|vera.mindy@example.com|ca|Canada|HR Manager|Employee|Active|October 20, 2025|Product
WRK-5403001|EXT-IG4MKTCB|VJ|Victoria Jackson|victoria.jackson@example.com|fr|France|Technical Support Specialist|Employee|Vacation|April 24, 2025|Other,Management,Support,+2
WRK-1711149|EXT-LO1BULKH|WS|Wesley Snipes|wesley.snipes@example.com|de|Germany|Social Media Manager|Employee|Inactive|February 5, 2025|Other
WRK-5438890|EXT-KDJ8DZSM|WS|Wesley Snipes|wesley.snipes@example.com|pt|Portugal|Customer Service Representative|Contractor|Vacation|December 14, 2025|Other,Management,Support,+1
WRK-6006015|EXT-JETPELD2|WG|William Green|william.green@example.com|cn|China|Logistics Manager|Employee|Vacation|October 21, 2025|Other,Management,Support,+1
WRK-2584052|EXT-Y9YHW9CV|WG|William Green|william.green@example.com|fr|France|Marketing Specialist|Contractor|Vacation|January 20, 2025|Product,Engineering,Design
WRK-4313858|EXT-878C2YX9|XH|Xavier Hill|xavier.hill@example.com|ar|Argentina|UX/UI Designer|Contractor|Inactive|April 25, 2025|Other,Management,Support
WRK-8860714|EXT-W2XKVUYL|YS|Yara Scott|yara.scott@example.com|jp|Japan|Technical Support Specialist|Employee|Active|February 1, 2025|Product,Engineering,Design,+1
WRK-3687847|EXT-REBXT8TO|YS|Yara Scott|yara.scott@example.com|fr|France|Accountant|Contractor|Vacation|October 8, 2025|Other,Management,Support
WRK-1845757|EXT-Q00PHUBX|YS|Yara Scott|yara.scott@example.com|jp|Japan|Accountant|Contractor|Active|September 8, 2025|Other,Management,Support,+1
WRK-5486561|EXT-030Q56WG|YF|Yvette Fielding|yvette.fielding@example.com|us|United States|Marketing Specialist|Employee|Active|February 18, 2025|Product,Engineering,Design
WRK-2184443|EXT-RNGK0TTH|ZB|Zoe Baker|zoe.baker@example.com|ca|Canada|Social Media Manager|Employee|Inactive|March 18, 2026|Product,Engineering
WRK-4974408|EXT-SYUQAJ4V|ZB|Zoe Baker|zoe.baker@example.com|cn|China|Technical Support Specialist|Contractor|Active|July 11, 2025|Product,Engineering,Design,+2
WRK-4134398|EXT-E63Q5ZVW|ZB|Zoe Baker|zoe.baker@example.com|jp|Japan|QA Tester|Contractor|Vacation|November 7, 2025|Product,Engineering,Design,+1
ROWS;
    $rows = array_map(static function ($line, $index) {
        [$worker,$external,$initials,$member,$email,$countryCode,$country,$role,$workerType,$status,$date,$teams] = explode('|', $line);
        $id = $index + 1;
        $since = date('Y-m-d', strtotime($date));
        $team = str_replace(',', '|', $teams);
        return compact('id','worker','external','member','initials','email','countryCode','country','role','workerType','status','since','team');
    }, explode("\n", $members), range(0, 99));
@endphp

<style>
    .demo-team { display:grid; gap:.75rem; width:100%; max-width:64rem; min-width:0; }
    .demo-team header,.demo-team-tools,.demo-team-person,.demo-team-country,.demo-team-id { display:flex; align-items:center; gap:.5rem; }
    .demo-team header { justify-content:space-between; }
    .demo-team h3 { display:flex; align-items:center; gap:.5rem; margin:0; font-size:1.25rem; font-weight:700; line-height:1.75rem; }
    .demo-team-tools { flex-wrap:wrap; }
    .demo-team-id,.demo-team-person small { color:var(--jds-muted); font-size:.75rem; line-height:1rem; }
    .demo-team-id { gap:.25rem; }
    .demo-team-person { gap:.75rem; }
    .demo-team-person > span:last-child { display:grid; }
    .demo-team-person strong { font-weight:500; }
    .demo-team-id .jds-button { width:1.25rem; min-width:1.25rem; height:1.25rem; min-height:1.25rem; padding:0; color:var(--jds-muted); }
    .demo-team-id .jds-button > svg { width:.75rem; height:.75rem; }
    .demo-team .jds-data-grid { --jds-data-grid-scroll-height:45rem; }
    .demo-team-person,.demo-team-id { min-width:0; }
    .demo-team-id > span { min-width:0; }
    .demo-team-country img { flex-shrink:0; border-radius:2px; object-fit:cover; }
    .demo-team-tags,.demo-team-footer { display:flex; align-items:center; gap:.25rem; }
    .demo-team-tags { white-space:nowrap; }
    .demo-team-footer { width:100%; justify-content:space-between; gap:.75rem; flex-wrap:wrap; }
    .demo-team-footer label { display:flex; align-items:center; gap:.5rem; }
    .demo-team-footer-end { display:flex; align-items:center; gap:.75rem; flex-wrap:wrap; }
    .demo-team-footer-buttons { display:flex; gap:.5rem; }
</style>
<section id="team-members" class="demo-team" aria-labelledby="team-title">
    <header>
        <h3 id="team-title">Team Members <x-jds::chip variant="secondary" size="sm"><span data-team-count>100</span></x-jds::chip></h3>
        <x-jds::button variant="primary" data-team-add>Add Member <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M8 1.75a.75.75 0 0 1 .75.75v4.75h4.75a.75.75 0 0 1 0 1.5H8.75v4.75a.75.75 0 0 1-1.5 0V8.75H2.5a.75.75 0 0 1 0-1.5h4.75V2.5A.75.75 0 0 1 8 1.75" clip-rule="evenodd"></path></svg></x-jds::button>
    </header>
    <div class="demo-team-tools">
        <x-jds::search-field aria-label="Search team members" style="width:min(100%, 16rem)">
            <x-jds::search-field.group><x-jds::search-field.search-icon /><x-jds::search-field.input placeholder="Search..." data-team-search /><x-jds::search-field.clear-button /></x-jds::search-field.group>
        </x-jds::search-field>
        <x-jds::dropdown>
            <x-jds::button variant="secondary" size="sm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M12.5 4c0 .174-.071.513-.885.888S9.538 5.5 8 5.5s-2.799-.237-3.615-.612C3.57 4.513 3.5 4.174 3.5 4s.071-.513.885-.888S6.462 2.5 8 2.5s2.799.237 3.615.612c.814.375.885.714.885.888m-1.448 2.66C10.158 6.888 9.115 7 8 7s-2.158-.113-3.052-.34l1.98 2.905c.21.308.322.672.322 1.044v3.37q.088.02.25.021c.422 0 .749-.14.95-.316.185-.162.3-.38.3-.684v-2.39c0-.373.112-.737.322-1.045zM8 1c3.314 0 6 1 6 3a3.24 3.24 0 0 1-.563 1.826l-3.125 4.584a.35.35 0 0 0-.062.2V13c0 1.5-1.25 2.5-2.75 2.5s-1.75-1-1.75-1v-3.89a.35.35 0 0 0-.061-.2L2.563 5.826A3.24 3.24 0 0 1 2 4c0-2 2.686-3 6-3m-.88 12.936q-.015-.008-.013-.01z" clip-rule="evenodd"></path></svg> Worker Type</x-jds::button>
            <x-jds::dropdown.popover>
                <x-jds::dropdown.menu selection-mode="single" :default-selected-keys="['type-all']" data-team-type-menu>
                    <x-jds::dropdown.item id="type-all"><x-jds::label>All</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="type-employee"><x-jds::label>Employee</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="type-contractor"><x-jds::label>Contractor</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                </x-jds::dropdown.menu>
            </x-jds::dropdown.popover>
        </x-jds::dropdown>
        <x-jds::dropdown>
            <x-jds::button variant="secondary" size="sm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M12.5 4c0 .174-.071.513-.885.888S9.538 5.5 8 5.5s-2.799-.237-3.615-.612C3.57 4.513 3.5 4.174 3.5 4s.071-.513.885-.888S6.462 2.5 8 2.5s2.799.237 3.615.612c.814.375.885.714.885.888m-1.448 2.66C10.158 6.888 9.115 7 8 7s-2.158-.113-3.052-.34l1.98 2.905c.21.308.322.672.322 1.044v3.37q.088.02.25.021c.422 0 .749-.14.95-.316.185-.162.3-.38.3-.684v-2.39c0-.373.112-.737.322-1.045zM8 1c3.314 0 6 1 6 3a3.24 3.24 0 0 1-.563 1.826l-3.125 4.584a.35.35 0 0 0-.062.2V13c0 1.5-1.25 2.5-2.75 2.5s-1.75-1-1.75-1v-3.89a.35.35 0 0 0-.061-.2L2.563 5.826A3.24 3.24 0 0 1 2 4c0-2 2.686-3 6-3m-.88 12.936q-.015-.008-.013-.01z" clip-rule="evenodd"></path></svg> Status</x-jds::button>
            <x-jds::dropdown.popover>
                <x-jds::dropdown.menu selection-mode="single" :default-selected-keys="['status-all']" data-team-status-menu>
                    <x-jds::dropdown.item id="status-all"><x-jds::label>All</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="status-active"><x-jds::label>Active</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="status-inactive"><x-jds::label>Inactive</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="status-vacation"><x-jds::label>Vacation</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                </x-jds::dropdown.menu>
            </x-jds::dropdown.popover>
        </x-jds::dropdown>
        <x-jds::dropdown>
            <x-jds::button variant="secondary" size="sm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M7.5 5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m1.405.75a3.001 3.001 0 0 1-5.81 0H1.747a.75.75 0 0 1 0-1.5h1.348a3.001 3.001 0 0 1 5.81 0h5.345a.75.75 0 0 1 0 1.5zm-7.158 4.5h5.345a3.001 3.001 0 0 1 5.811 0h1.347a.75.75 0 1 1 0 1.5h-1.347a3.001 3.001 0 0 1-5.81 0H1.746a.75.75 0 0 1 0-1.5m8.25-.75a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3" clip-rule="evenodd"></path></svg> Sort</x-jds::button>
            <x-jds::dropdown.popover>
                <x-jds::dropdown.menu selection-mode="single" :default-selected-keys="['sort-member']" data-team-sort-menu>
                    <x-jds::dropdown.item id="sort-worker"><x-jds::label>Worker ID</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="sort-member"><x-jds::label>Member</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="sort-country"><x-jds::label>Country</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="sort-role"><x-jds::label>Role</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="sort-workerType"><x-jds::label>Worker Type</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="sort-status"><x-jds::label>Status</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="sort-since"><x-jds::label>Start Date</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                </x-jds::dropdown.menu>
            </x-jds::dropdown.popover>
        </x-jds::dropdown>
        <x-jds::dropdown>
            <x-jds::button variant="secondary" size="sm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M12 3.5h-1.25v9H12a1.5 1.5 0 0 0 1.5-1.5V5A1.5 1.5 0 0 0 12 3.5m-5.25 0h2.5v9h-2.5zm-1.5 0H4A1.5 1.5 0 0 0 2.5 5v6A1.5 1.5 0 0 0 4 12.5h1.25zM4 2a3 3 0 0 0-3 3v6a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V5a3 3 0 0 0-3-3z" clip-rule="evenodd"></path></svg> Columns</x-jds::button>
            <x-jds::dropdown.popover>
                <x-jds::dropdown.menu selection-mode="multiple" :default-selected-keys="['columns-worker','columns-external','columns-member','columns-country','columns-role','columns-workerType','columns-status','columns-since','columns-team','columns-action']" data-team-columns-menu>
                    <x-jds::dropdown.item id="columns-worker"><x-jds::label>Worker ID</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="columns-external"><x-jds::label>External Worker ID</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="columns-member"><x-jds::label>Member</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="columns-country"><x-jds::label>Country</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="columns-role"><x-jds::label>Role</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="columns-workerType"><x-jds::label>Worker Type</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="columns-status"><x-jds::label>Status</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="columns-since"><x-jds::label>Start Date</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="columns-team"><x-jds::label>Teams</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                    <x-jds::dropdown.item id="columns-action"><x-jds::label>Actions</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                </x-jds::dropdown.menu>
            </x-jds::dropdown.popover>
        </x-jds::dropdown>
    </div>
    <x-jds::data-grid id="team-grid" :columns="$columns" :rows="$rows" selection-mode="multiple" show-selection-checkboxes
        sort-column="member" sticky-header aria-labelledby="team-title" style="min-width:1600px;table-layout:fixed;width:min-content">
        <x-slot:footer>
            <div class="demo-team-footer">
                <x-jds::pagination size="sm" id="team-pages" :total-pages="10" windowed aria-label="Member pages">
                    <x-jds::pagination.content>
                        <x-jds::pagination.item><x-jds::pagination.previous><x-jds::pagination.previous-icon /></x-jds::pagination.previous></x-jds::pagination.item>
                        @foreach (range(1, 10) as $page)
                            @if ($page === 2)<x-jds::pagination.item ellipsis="start"><x-jds::pagination.ellipsis /></x-jds::pagination.item>@endif
                            @if ($page === 10)<x-jds::pagination.item ellipsis="end"><x-jds::pagination.ellipsis /></x-jds::pagination.item>@endif
                            <x-jds::pagination.item :page="$page"><x-jds::pagination.link :page="$page">{{ $page }}</x-jds::pagination.link></x-jds::pagination.item>
                        @endforeach
                        <x-jds::pagination.item><x-jds::pagination.next><x-jds::pagination.next-icon /></x-jds::pagination.next></x-jds::pagination.item>
                    </x-jds::pagination.content>
                </x-jds::pagination>
                <div class="demo-team-footer-end">
                <x-jds::inline-select default-value="10" aria-label="Rows per page" data-team-page-size>
                    <x-jds::inline-select.trigger><span>Rows per page</span><x-jds::inline-select.value /><x-jds::inline-select.indicator /></x-jds::inline-select.trigger>
                    <x-jds::inline-select.popover><x-jds::list-box>@foreach ([10,25,50,100] as $size)<x-jds::list-box.item :value="$size">{{ $size }}<x-jds::list-box.item-indicator /></x-jds::list-box.item>@endforeach</x-jds::list-box></x-jds::inline-select.popover>
                </x-jds::inline-select>
                <x-jds::separator orientation="vertical" style="height:1rem;" />
                <span data-team-selected>0 of 100 selected</span>
                <div class="demo-team-footer-buttons">
                    <x-jds::button variant="secondary" size="sm" data-team-previous>Previous</x-jds::button>
                    <x-jds::button variant="secondary" size="sm" data-team-next>Next</x-jds::button>
                </div>
                </div>
            </div>
        </x-slot:footer>
    </x-jds::data-grid>
    <dialog aria-labelledby="team-dialog-title">
        <form method="dialog" style="display:grid;gap:1rem;">
            <h4 id="team-dialog-title">Member</h4>
            <x-jds::text-field name="member"><x-jds::label>Name</x-jds::label><x-jds::input required /></x-jds::text-field>
            <x-jds::button type="submit" value="confirm">Done</x-jds::button>
        </form>
    </dialog>
</section>

<script type="module">
    const team = document.getElementById('team-members');
    const table = document.getElementById('team-grid');
    const dialog = team.querySelector('dialog');
    const typeMenu = team.querySelector('[data-team-type-menu]');
    const statusMenu = team.querySelector('[data-team-status-menu]');
    const sortMenu = team.querySelector('[data-team-sort-menu]');
    const columnMenu = team.querySelector('[data-team-columns-menu]');
    const search = team.querySelector('[data-team-search]');
    const size = team.querySelector('[data-team-page-size]');
    const pagination = team.querySelector('#team-pages');
    const previous = team.querySelector('[data-team-previous]');
    const next = team.querySelector('[data-team-next]');
    function updateSummary() {
        team.querySelector('[data-team-count]').textContent = table.filteredRowCount;
        team.querySelector('[data-team-selected]').textContent = `${table.selectedKeys.length} of ${table.filteredRowCount} selected`;
        pagination.dataset.totalPages = table.totalPages;
        pagination.dispatchEvent(new CustomEvent('jds:pagination-set-page', {detail:{page:table.page}}));
        previous.disabled = table.page === 1;
        next.disabled = table.page === table.totalPages;
    }
    table.addEventListener('viewchange', updateSummary);
    table.addEventListener('selectionchange', updateSummary);
    search.addEventListener('input', () => { table.search = search.value; });
    size.addEventListener('change', () => { table.pageSize = Number(size.value); });
    pagination.addEventListener('jds:pagination-change', ({detail}) => { table.page = detail.page; });
    previous.addEventListener('click', () => { table.page--; });
    next.addEventListener('click', () => { table.page++; });
    function updateFilters() {
        const type = typeMenu.selectedKeys[0]?.slice(5);
        const status = statusMenu.selectedKeys[0]?.slice(7);
        table.filters = {workerType:type === 'all' ? null : type, status:status === 'all' ? null : status};
    }
    typeMenu.addEventListener('selectionchange', updateFilters);
    statusMenu.addEventListener('selectionchange', updateFilters);
    sortMenu.addEventListener('selectionchange', () => {
        const column = sortMenu.selectedKeys[0]?.slice(5);
        if (column) table.sortDescriptor = {column, direction:table.sortDescriptor?.column === column && table.sortDescriptor.direction === 'ascending' ? 'descending' : 'ascending'};
    });
    columnMenu.addEventListener('selectionchange', () => {
        table.visibleColumns = columnMenu.selectedKeys.map(key => key.slice(8));
    });
    team.addEventListener('click', event => {
        const copy = event.target.closest('[data-worker-copy]');
        const worker = event.target.closest('[data-worker-detail]');
        if (copy) {
            const text = copy.dataset.workerCopy;
            const fallback = () => {
                const input = document.createElement('textarea');
                input.value = text;
                input.style.cssText = 'position:fixed;opacity:0;pointer-events:none';
                document.body.append(input);
                input.select();
                document.execCommand('copy');
                input.remove();
                copy.focus({preventScroll:true});
            };
            if (navigator.clipboard?.writeText) navigator.clipboard.writeText(text).catch(fallback);
            else fallback();
        }
        if (worker || event.target.closest('[data-team-add]')) {
            dialog.querySelector('h4').textContent = worker ? 'Member Details' : 'Add Member';
            dialog.querySelector('input').value = worker?.dataset.workerDetail ?? '';
            dialog.showModal();
        }
    });
    table.pageSize = 10;
</script>
