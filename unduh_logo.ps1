# Unduh logo brand otomatis lewat logo.dev (butuh token gratis)
# 1) Daftar gratis di https://www.logo.dev lalu salin "publishable key" (diawali pk_)
# 2) Tempel di $token di bawah, lalu jalankan:  powershell -ExecutionPolicy Bypass -File unduh_logo.ps1
$token = "pk_K-bOP_uQQdqThL58fg9zLQ"
$out   = "C:\xampp\htdocs\poser\public\images\brands"
New-Item -ItemType Directory -Force -Path $out | Out-Null

$brands = @(
    @{ b="11:11"; s="11-11"; d="" }
    @{ b="187 Killer Pads"; s="187-killer-pads"; d="187killerpads.com" }
    @{ b="Ace"; s="ace"; d="acetrucks.com" }
    @{ b="Adidas"; s="adidas"; d="adidas.com" }
    @{ b="Alien Workshop"; s="alien-workshop"; d="alienworkshop.com" }
    @{ b="Almost"; s="almost"; d="almostskateboards.com" }
    @{ b="Alva"; s="alva"; d="alvaskates.com" }
    @{ b="Anti Hero"; s="anti-hero"; d="antiheroskateboards.com" }
    @{ b="ASICS Skateboarding"; s="asics-skateboarding"; d="asics.com" }
    @{ b="Autobahn"; s="autobahn"; d="" }
    @{ b="Baker"; s="baker"; d="bakerskateboards.com" }
    @{ b="Birdhouse"; s="birdhouse"; d="birdhouseskateboards.com" }
    @{ b="Black Magic"; s="black-magic"; d="" }
    @{ b="Blind"; s="blind"; d="blindskateboards.com" }
    @{ b="Bones"; s="bones"; d="bonesbearings.com" }
    @{ b="Bro Style"; s="bro-style"; d="" }
    @{ b="Bronson Speed Co."; s="bronson-speed-co"; d="bronsonspeedco.com" }
    @{ b="Bullet"; s="bullet"; d="" }
    @{ b="Converse"; s="converse"; d="converse.com" }
    @{ b="Converse Skateboarding"; s="converse-skateboarding"; d="converse.com" }
    @{ b="Creature"; s="creature"; d="creatureskateboards.com" }
    @{ b="DC Shoes"; s="dc-shoes"; d="dcshoes.com" }
    @{ b="DGK"; s="dgk"; d="dgkallday.com" }
    @{ b="Dickies"; s="dickies"; d="dickies.com" }
    @{ b="Element"; s="element"; d="elementbrand.com" }
    @{ b="Emerica"; s="emerica"; d="emerica.com" }
    @{ b="Enjoi"; s="enjoi"; d="enjoiskateboards.com" }
    @{ b="eS"; s="es"; d="" }
    @{ b="Etnies"; s="etnies"; d="etnies.com" }
    @{ b="Fallen"; s="fallen"; d="fallenfootwear.com" }
    @{ b="Flip"; s="flip"; d="flipskateboards.com" }
    @{ b="Girl"; s="girl"; d="girlskateboards.com" }
    @{ b="Globe"; s="globe"; d="globebrand.com" }
    @{ b="Hours Is Yours"; s="hours-is-yours"; d="" }
    @{ b="Independent"; s="independent"; d="independenttrucks.com" }
    @{ b="iPath"; s="ipath"; d="" }
    @{ b="Jessup"; s="jessup"; d="jessupgriptape.com" }
    @{ b="Krooked"; s="krooked"; d="krookedskateboards.com" }
    @{ b="Krux"; s="krux"; d="kruxtrucks.com" }
    @{ b="Last Resort AB"; s="last-resort-ab"; d="lastresortab.com" }
    @{ b="Lurpiv"; s="lurpiv"; d="" }
    @{ b="Madness"; s="madness"; d="" }
    @{ b="Meow Skateboards"; s="meow-skateboards"; d="meowskateboards.com" }
    @{ b="Mini Logo"; s="mini-logo"; d="" }
    @{ b="Mob"; s="mob"; d="mobgrip.com" }
    @{ b="Modus"; s="modus"; d="" }
    @{ b="New Balance Numeric"; s="new-balance-numeric"; d="newbalance.com" }
    @{ b="Nike SB"; s="nike-sb"; d="nike.com" }
    @{ b="OJ"; s="oj"; d="ojwheels.com" }
    @{ b="Olympia Supply"; s="olympia-supply"; d="" }
    @{ b="Opera"; s="opera"; d="" }
    @{ b="Opus"; s="opus"; d="" }
    @{ b="Orbs"; s="orbs"; d="" }
    @{ b="Osiris"; s="osiris"; d="osirisshoes.com" }
    @{ b="Pepper Griptape Co"; s="pepper-griptape-co"; d="peppergriptape.com" }
    @{ b="Pig"; s="pig"; d="pigwheels.com" }
    @{ b="Plan B"; s="plan-b"; d="planbskateboards.com" }
    @{ b="Portland Wheel Company"; s="portland-wheel-company"; d="" }
    @{ b="Poser Patrol"; s="poser-patrol"; d="" }
    @{ b="Powell Peralta"; s="powell-peralta"; d="powellperalta.com" }
    @{ b="Primitive"; s="primitive"; d="primitiveskate.com" }
    @{ b="Pro-Tec"; s="pro-tec"; d="pro-tec.net" }
    @{ b="Real"; s="real"; d="realskateboards.com" }
    @{ b="Ricta"; s="ricta"; d="rictawheels.com" }
    @{ b="Ruckus"; s="ruckus"; d="" }
    @{ b="Santa Cruz"; s="santa-cruz"; d="santacruzskateboards.com" }
    @{ b="Satori"; s="satori"; d="" }
    @{ b="Shake Junt"; s="shake-junt"; d="shakejunt.com" }
    @{ b="SKF"; s="skf"; d="" }
    @{ b="Slappy"; s="slappy"; d="slappytrucks.com" }
    @{ b="Slime Balls"; s="slime-balls"; d="" }
    @{ b="Snot"; s="snot"; d="" }
    @{ b="Spitfire"; s="spitfire"; d="spitfirewheels.com" }
    @{ b="Tanabata"; s="tanabata"; d="" }
    @{ b="Tensor"; s="tensor"; d="tensortrucks.com" }
    @{ b="The Heated Wheel"; s="the-heated-wheel"; d="" }
    @{ b="Thrasher"; s="thrasher"; d="thrashermagazine.com" }
    @{ b="Thunder"; s="thunder"; d="thundertrucks.com" }
    @{ b="Toy Machine"; s="toy-machine"; d="toymachine.com" }
    @{ b="Triple Eight"; s="triple-eight"; d="tripleeight.com" }
    @{ b="Vans"; s="vans"; d="vans.com" }
    @{ b="Venture"; s="venture"; d="venturetrucks.com" }
    @{ b="Zero"; s="zero"; d="zeroskateboards.com" }
)

$ok=0; $skip=@(); $fail=@()
foreach ($x in $brands) {
    if (-not $x.d) { $skip += $x.b; continue }
    $url  = "https://img.logo.dev/$($x.d)?token=$token&format=png&size=400"
    $file = Join-Path $out "$($x.s).png"
    try {
        Invoke-WebRequest -Uri $url -OutFile $file -UseBasicParsing -ErrorAction Stop
        $ok++; Write-Host "OK    $($x.b)"
    } catch {
        $fail += $x.b; Write-Host "GAGAL $($x.b)" -ForegroundColor Red
    }
}
Write-Host ""
Write-Host "Berhasil: $ok"
Write-Host "Domain belum diisi (cari manual): $($skip -join ', ')"
Write-Host "Gagal (cek domain/token): $($fail -join ', ')"
