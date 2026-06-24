package com.compulsorycoach.ai.ui.screens

import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.PaddingValues
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.size
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.Lock
import androidx.compose.material3.Card
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.Icon
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.alpha
import androidx.compose.ui.draw.clip
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.hilt.navigation.compose.hiltViewModel
import com.compulsorycoach.ai.data.models.HistoryEntry
import com.compulsorycoach.ai.data.models.Level
import com.compulsorycoach.ai.ui.theme.BackgroundCard
import com.compulsorycoach.ai.ui.theme.BackgroundCardLight
import com.compulsorycoach.ai.ui.theme.BackgroundDark
import com.compulsorycoach.ai.ui.theme.NavyDeep
import com.compulsorycoach.ai.ui.theme.ScoreDeveloping
import com.compulsorycoach.ai.ui.theme.ScoreExcellent
import com.compulsorycoach.ai.ui.theme.ScoreGood
import com.compulsorycoach.ai.ui.theme.ScoreAcceptable
import com.compulsorycoach.ai.ui.theme.ScoreLow
import com.compulsorycoach.ai.ui.theme.TealAccent
import com.compulsorycoach.ai.ui.theme.TealLight
import com.compulsorycoach.ai.ui.theme.TextPrimary
import com.compulsorycoach.ai.ui.theme.TextSecondary
import com.compulsorycoach.ai.ui.viewmodels.HomeViewModel
import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale

@Composable
fun HomeScreen(
    onLevelSelected: (Int) -> Unit,
    onHistoryItemClick: (Long) -> Unit,
    viewModel: HomeViewModel = hiltViewModel()
) {
    val levels by viewModel.levels.collectAsState()
    val recentHistory by viewModel.recentHistory.collectAsState()

    LazyColumn(
        modifier = Modifier
            .fillMaxSize()
            .background(BackgroundDark),
        contentPadding = PaddingValues(bottom = 32.dp)
    ) {
        item {
            Box(
                modifier = Modifier
                    .fillMaxWidth()
                    .background(NavyDeep)
                    .padding(top = 52.dp, bottom = 28.dp, start = 20.dp, end = 20.dp)
            ) {
                Column {
                    Text(text = "🤸", fontSize = 40.sp)
                    Spacer(modifier = Modifier.height(10.dp))
                    Text(
                        text = "Compulsory Coach",
                        style = MaterialTheme.typography.headlineLarge,
                        color = TextPrimary,
                        fontWeight = FontWeight.Bold
                    )
                    Text(
                        text = "Entrenamiento inteligente con IA",
                        style = MaterialTheme.typography.bodyMedium,
                        color = TextSecondary
                    )
                }
            }
        }

        item {
            Spacer(modifier = Modifier.height(24.dp))
            Text(
                text = "Selecciona tu Nivel",
                style = MaterialTheme.typography.titleLarge,
                color = TextPrimary,
                fontWeight = FontWeight.SemiBold,
                modifier = Modifier.padding(horizontal = 20.dp)
            )
            Spacer(modifier = Modifier.height(12.dp))
        }

        items(levels) { level ->
            LevelCard(level = level, onClick = { if (level.isUnlocked) onLevelSelected(level.id) })
        }

        if (recentHistory.isNotEmpty()) {
            item {
                Spacer(modifier = Modifier.height(28.dp))
                Text(
                    text = "Evaluaciones Recientes",
                    style = MaterialTheme.typography.titleLarge,
                    color = TextPrimary,
                    fontWeight = FontWeight.SemiBold,
                    modifier = Modifier.padding(horizontal = 20.dp)
                )
                Spacer(modifier = Modifier.height(12.dp))
            }
            items(recentHistory) { entry ->
                HistoryCard(entry = entry, onClick = { onHistoryItemClick(entry.id) })
            }
        }
    }
}

@Composable
private fun LevelCard(level: Level, onClick: () -> Unit) {
    Card(
        modifier = Modifier
            .fillMaxWidth()
            .padding(horizontal = 20.dp, vertical = 6.dp)
            .alpha(if (level.isUnlocked) 1f else 0.5f)
            .clickable { onClick() },
        shape = RoundedCornerShape(16.dp),
        colors = CardDefaults.cardColors(containerColor = BackgroundCard)
    ) {
        Row(
            modifier = Modifier
                .fillMaxWidth()
                .padding(20.dp),
            verticalAlignment = Alignment.CenterVertically
        ) {
            Column(modifier = Modifier.weight(1f)) {
                Row(verticalAlignment = Alignment.CenterVertically) {
                    Text(
                        text = level.name,
                        style = MaterialTheme.typography.titleLarge,
                        color = if (level.isUnlocked) TealAccent else TextSecondary,
                        fontWeight = FontWeight.Bold
                    )
                    if (!level.isUnlocked) {
                        Spacer(modifier = Modifier.width(8.dp))
                        Text(
                            text = "Próximamente",
                            style = MaterialTheme.typography.bodySmall,
                            color = TextSecondary
                        )
                    }
                }
                Spacer(modifier = Modifier.height(4.dp))
                Text(
                    text = level.description,
                    style = MaterialTheme.typography.bodySmall,
                    color = TextSecondary,
                    maxLines = 2
                )
                if (level.isUnlocked && level.apparatuses.isNotEmpty()) {
                    Spacer(modifier = Modifier.height(8.dp))
                    Text(
                        text = "${level.apparatuses.size} aparatos • ${level.apparatuses.sumOf { it.elements.size }} elementos",
                        style = MaterialTheme.typography.labelLarge,
                        color = TealLight
                    )
                }
            }
            if (!level.isUnlocked) {
                Icon(
                    imageVector = Icons.Default.Lock,
                    contentDescription = null,
                    tint = TextSecondary,
                    modifier = Modifier.size(22.dp)
                )
            }
        }
    }
}

@Composable
private fun HistoryCard(entry: HistoryEntry, onClick: () -> Unit) {
    val scoreColor = when {
        entry.score >= 9f -> ScoreExcellent
        entry.score >= 8f -> ScoreGood
        entry.score >= 7f -> ScoreAcceptable
        entry.score >= 6f -> ScoreDeveloping
        else -> ScoreLow
    }
    val fmt = SimpleDateFormat("dd/MM HH:mm", Locale.getDefault())

    Card(
        modifier = Modifier
            .fillMaxWidth()
            .padding(horizontal = 20.dp, vertical = 4.dp)
            .clickable { onClick() },
        shape = RoundedCornerShape(12.dp),
        colors = CardDefaults.cardColors(containerColor = BackgroundCardLight)
    ) {
        Row(
            modifier = Modifier
                .fillMaxWidth()
                .padding(16.dp),
            verticalAlignment = Alignment.CenterVertically
        ) {
            Box(
                modifier = Modifier
                    .size(50.dp)
                    .clip(RoundedCornerShape(10.dp))
                    .background(scoreColor.copy(alpha = 0.15f)),
                contentAlignment = Alignment.Center
            ) {
                Text(
                    text = String.format("%.1f", entry.score),
                    color = scoreColor,
                    fontWeight = FontWeight.Bold,
                    fontSize = 17.sp
                )
            }
            Spacer(modifier = Modifier.width(14.dp))
            Column(modifier = Modifier.weight(1f)) {
                Text(
                    text = entry.elementName,
                    style = MaterialTheme.typography.bodyLarge,
                    color = TextPrimary,
                    fontWeight = FontWeight.Medium
                )
                Text(
                    text = "${entry.apparatusName} • Nivel ${entry.levelId}",
                    style = MaterialTheme.typography.bodySmall,
                    color = TextSecondary
                )
            }
            Text(
                text = fmt.format(Date(entry.timestamp)),
                style = MaterialTheme.typography.bodySmall,
                color = TextSecondary
            )
        }
    }
}
