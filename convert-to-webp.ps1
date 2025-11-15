# WebP Conversion Script for Laravel Storage
# Converts PNG/JPG/JPEG images to WebP format while preserving originals
# Based on project memory: minimum 204800 bytes, max width 1920px, PNG quality 80, alpha 85, JPG quality 75, method 6

param(
    [string]$Path = "storage\app\public",
    [string]$CwebpPath = "cwebp", # Assumes cwebp is in PATH, otherwise provide full path
    [int]$MinFileSize = 204800, # 200KB minimum
    [int]$MaxWidth = 1920,
    [int]$PngQuality = 80,
    [int]$AlphaQuality = 85,
    [int]$JpgQuality = 75,
    [int]$Method = 6
)

$LogFile = "webp-conversion.log"
$StartTime = Get-Date

Write-Host "======================================" -ForegroundColor Cyan
Write-Host "WebP Conversion Script Started" -ForegroundColor Cyan
Write-Host "Time: $StartTime" -ForegroundColor Cyan
Write-Host "======================================" -ForegroundColor Cyan
Write-Host ""

# Test if cwebp is available
try {
    $null = & $CwebpPath -version 2>&1
    Write-Host "cwebp found and ready" -ForegroundColor Green
} catch {
    Write-Host "ERROR: cwebp not found!" -ForegroundColor Red
    Write-Host "Please install WebP tools and add to PATH" -ForegroundColor Yellow
    Write-Host "Download from: https://developers.google.com/speed/webp/download" -ForegroundColor Yellow
    exit 1
}

# Initialize counters
$TotalFiles = 0
$ConvertedFiles = 0
$SkippedFiles = 0
$ErrorFiles = 0

# Clear or create log file
"WebP Conversion Log - $StartTime" | Out-File -FilePath $LogFile

# Get all image files recursively
$ImageExtensions = @('*.png', '*.jpg', '*.jpeg', '*.PNG', '*.JPG', '*.JPEG')
$AllImages = @()

foreach ($ext in $ImageExtensions) {
    $AllImages += Get-ChildItem -Path $Path -Filter $ext -Recurse -File
}

$TotalFiles = $AllImages.Count
Write-Host "Found $TotalFiles image(s) to process" -ForegroundColor Cyan
Write-Host ""

foreach ($Image in $AllImages) {
    $InputPath = $Image.FullName
    $OutputPath = [System.IO.Path]::ChangeExtension($InputPath, ".webp")
    $RelativePath = $InputPath.Replace((Get-Location).Path + "\", "")
    
    # Skip if WebP already exists
    if (Test-Path $OutputPath) {
        Write-Host "SKIP: $RelativePath (WebP already exists)" -ForegroundColor Yellow
        "SKIP: $RelativePath - WebP already exists" | Out-File -FilePath $LogFile -Append
        $SkippedFiles++
        continue
    }
    
    # Check minimum file size
    if ($Image.Length -lt $MinFileSize) {
        Write-Host "SKIP: $RelativePath (File size: $($Image.Length) bytes, minimum: $MinFileSize bytes)" -ForegroundColor Yellow
        "SKIP: $RelativePath - Too small ($($Image.Length) bytes)" | Out-File -FilePath $LogFile -Append
        $SkippedFiles++
        continue
    }
    
    # Determine quality based on file type
    $Quality = $JpgQuality
    $AdditionalParams = @()
    
    if ($Image.Extension -match '\.(png|PNG)$') {
        $Quality = $PngQuality
        $AdditionalParams += @("-alpha_q", $AlphaQuality)
    }
    
    # Build cwebp command
    $CwebpArgs = @(
        $InputPath,
        "-o", $OutputPath,
        "-q", $Quality,
        "-m", $Method,
        "-resize", $MaxWidth, "0"  # Resize width to max, height auto
    ) + $AdditionalParams
    
    try {
        Write-Host "Converting: $RelativePath" -ForegroundColor White
        
        # Execute cwebp
        $Output = & $CwebpPath $CwebpArgs 2>&1
        
        if ($LASTEXITCODE -eq 0 -and (Test-Path $OutputPath)) {
            $OriginalSize = $Image.Length
            $WebPSize = (Get-Item $OutputPath).Length
            $Savings = [math]::Round((($OriginalSize - $WebPSize) / $OriginalSize) * 100, 2)
            
            Write-Host "  SUCCESS: Saved $Savings% ($OriginalSize to $WebPSize bytes)" -ForegroundColor Green
            "SUCCESS: $RelativePath - Saved $Savings% ($OriginalSize to $WebPSize bytes)" | Out-File -FilePath $LogFile -Append
            $ConvertedFiles++
        } else {
            Write-Host "  ERROR: Conversion failed" -ForegroundColor Red
            "ERROR: $RelativePath - Conversion failed: $Output" | Out-File -FilePath $LogFile -Append
            $ErrorFiles++
        }
    } catch {
        Write-Host "  ERROR: $($_.Exception.Message)" -ForegroundColor Red
        "ERROR: $RelativePath - Exception: $($_.Exception.Message)" | Out-File -FilePath $LogFile -Append
        $ErrorFiles++
    }
}

$EndTime = Get-Date
$Duration = $EndTime - $StartTime

Write-Host ""
Write-Host "======================================" -ForegroundColor Cyan
Write-Host "Conversion Complete!" -ForegroundColor Cyan
Write-Host "======================================" -ForegroundColor Cyan
Write-Host "Total Images Found:  $TotalFiles" -ForegroundColor White
Write-Host "Successfully Converted: $ConvertedFiles" -ForegroundColor Green
Write-Host "Skipped:             $SkippedFiles" -ForegroundColor Yellow
Write-Host "Errors:              $ErrorFiles" -ForegroundColor Red
Write-Host "Duration:            $($Duration.ToString('hh\:mm\:ss'))" -ForegroundColor White
Write-Host ""
Write-Host "Log saved to: $LogFile" -ForegroundColor Cyan
Write-Host ""

# Summary to log
"" | Out-File -FilePath $LogFile -Append
"========================================" | Out-File -FilePath $LogFile -Append
"SUMMARY" | Out-File -FilePath $LogFile -Append
"========================================" | Out-File -FilePath $LogFile -Append
"Total Images: $TotalFiles" | Out-File -FilePath $LogFile -Append
"Converted: $ConvertedFiles" | Out-File -FilePath $LogFile -Append
"Skipped: $SkippedFiles" | Out-File -FilePath $LogFile -Append
"Errors: $ErrorFiles" | Out-File -FilePath $LogFile -Append
"Duration: $($Duration.ToString('hh\:mm\:ss'))" | Out-File -FilePath $LogFile -Append
"End Time: $EndTime" | Out-File -FilePath $LogFile -Append
