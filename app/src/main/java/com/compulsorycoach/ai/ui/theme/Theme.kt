package com.compulsorycoach.ai.ui.theme

import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.darkColorScheme
import androidx.compose.runtime.Composable
import androidx.compose.ui.graphics.Color

private val DarkColors = darkColorScheme(
    primary = NavyMedium,
    onPrimary = Color.White,
    primaryContainer = NavyDeep,
    onPrimaryContainer = TealLight,
    secondary = TealAccent,
    onSecondary = Color.Black,
    secondaryContainer = Color(0xFF004D5E),
    onSecondaryContainer = TealLight,
    background = BackgroundDark,
    onBackground = TextPrimary,
    surface = BackgroundCard,
    onSurface = TextPrimary,
    surfaceVariant = BackgroundCardLight,
    onSurfaceVariant = TextSecondary,
    outline = DividerColor,
    error = ErrorHigh,
    onError = Color.White
)

@Composable
fun CompulsoryCoachTheme(content: @Composable () -> Unit) {
    MaterialTheme(
        colorScheme = DarkColors,
        typography = CompulsoryTypography,
        content = content
    )
}
