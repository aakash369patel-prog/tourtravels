$ErrorActionPreference = "Continue"
$root = Split-Path -Parent $PSScriptRoot
$base = Join-Path $root "public\images\tours"
New-Item -ItemType Directory -Force -Path (Join-Path $base "categories") | Out-Null
New-Item -ItemType Directory -Force -Path (Join-Path $base "packages") | Out-Null

$headers = @{
    "User-Agent" = "TourTravelsSite/1.0 (image-setup; contact@example.com)"
    "Accept"     = "image/*"
}

# Stable Wikimedia Commons thumbnails (India / travel)
$downloads = @{
    (Join-Path $base "hero-india.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/b/bd/Taj_Mahal%2C_Agra%2C_India_edit.jpg/1920px-Taj_Mahal%2C_Agra%2C_India_edit.jpg"
    (Join-Path $base "banner-offers.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/6/67/Taj_Mahal_in_India_-_Kristian_Bertel.jpg/1280px-Taj_Mahal_in_India_-_Kristian_Bertel.jpg"
    (Join-Path $base "categories\himachal-pradesh.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/b/b5/Kasol%2C_Himachal_Pradesh.jpg/800px-Kasol%2C_Himachal_Pradesh.jpg"
    (Join-Path $base "categories\rajasthan.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/8/81/Amber_fort%2C_Jaipur.jpg/800px-Amber_fort%2C_Jaipur.jpg"
    (Join-Path $base "categories\ladakh.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/c/c5/Leh_Palace_Ladakh.jpg/800px-Leh_Palace_Ladakh.jpg"
    (Join-Path $base "categories\kashmir.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/7/77/Dal_Lake%2C_Srinagar%2C_India.jpg/800px-Dal_Lake%2C_Srinagar%2C_India.jpg"
    (Join-Path $base "categories\kerala.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/e/e7/Backwater_Kerala.jpg/800px-Backwater_Kerala.jpg"
    (Join-Path $base "categories\uttarakhand.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/f/fd/Lakshman_Jhula_Bridge_at_Rishikesh.jpg/800px-Lakshman_Jhula_Bridge_at_Rishikesh.jpg"
    (Join-Path $base "packages\default-himalaya.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/b/b5/Kasol%2C_Himachal_Pradesh.jpg/800px-Kasol%2C_Himachal_Pradesh.jpg"
    (Join-Path $base "packages\classic-shimla-manali.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/9/9b/Mall_Road%2C_Shimla.jpg/800px-Mall_Road%2C_Shimla.jpg"
    (Join-Path $base "packages\enchanting-manali.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/5/55/Solang_Valley.jpg/800px-Solang_Valley.jpg"
    (Join-Path $base "packages\manali-honeymoon.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/5/55/Solang_Valley.jpg/800px-Solang_Valley.jpg"
    (Join-Path $base "packages\golden-triangle.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/6/67/Taj_Mahal_in_India_-_Kristian_Bertel.jpg/800px-Taj_Mahal_in_India_-_Kristian_Bertel.jpg"
    (Join-Path $base "packages\rajasthan-explorer.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/8/81/Amber_fort%2C_Jaipur.jpg/800px-Amber_fort%2C_Jaipur.jpg"
    (Join-Path $base "packages\ladakh.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/3/3d/Pangong_Lake%2C_Ladakh.jpg/800px-Pangong_Lake%2C_Ladakh.jpg"
    (Join-Path $base "packages\kashmir.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/7/77/Dal_Lake%2C_Srinagar%2C_India.jpg/800px-Dal_Lake%2C_Srinagar%2C_India.jpg"
    (Join-Path $base "packages\manali-family.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/5/55/Solang_Valley.jpg/800px-Solang_Valley.jpg"
    (Join-Path $base "packages\shimla-family.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/9/9b/Mall_Road%2C_Shimla.jpg/800px-Mall_Road%2C_Shimla.jpg"
    (Join-Path $base "packages\uttarakhand.jpg") = "https://upload.wikimedia.org/wikipedia/commons/thumb/f/fd/Lakshman_Jhula_Bridge_at_Rishikesh.jpg/800px-Lakshman_Jhula_Bridge_at_Rishikesh.jpg"
}

$ok = 0
$fail = 0
foreach ($entry in $downloads.GetEnumerator()) {
    Write-Host "Downloading $($entry.Key)"
    try {
        Invoke-WebRequest -Uri $entry.Value -OutFile $entry.Key -UseBasicParsing -Headers $headers
        $ok++
    } catch {
        Write-Warning "Failed: $($entry.Key) — $($_.Exception.Message)"
        $fail++
    }
}

Write-Host "Done. $ok succeeded, $fail failed."