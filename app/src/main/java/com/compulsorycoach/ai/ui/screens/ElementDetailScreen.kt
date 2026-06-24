package com.compulsorycoach.ai.ui.screens

import androidx.compose.foundation.background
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
import androidx.compose.material.icons.automirrored.filled.ArrowBack
import androidx.compose.material.icons.filled.PlayArrow
import androidx.compose.material3.Button
import androidx.compose.material3.ButtonDefaults
import androidx.compose.material3.Card
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.CircularProgressIndicator
import androidx.compose.material3.Divider
import androidx.compose.material3.ExperimentalMaterial3Api
import androidx.compose.material3.Icon
import androidx.compose.material3.IconButton
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.Scaffold
import androidx.compose.material3.Text
import androidx.compose.material3.TopAppBar
import androidx.compose.material3.TopAppBarDefaults
import androidx.compose.runtime.Composable
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.hilt.navigation.compose.hiltViewModel
import com.compulsorycoach.ai.data.models.Element
import com.compulsorycoach.ai.data.models.ElementError
import com.compulsorycoach.ai.data.models.ErrorSeverity
import com.compulsorycoach.ai.ui.theme.BackgroundCard
import com.compulsorycoach.ai.ui.theme.BackgroundCardLight
import com.compulsorycoach.ai.ui.theme.BackgroundDark
import com.compulsorycoach.ai.ui.theme.DividerColor
import com.compulsorycoach.ai.ui.theme.ErrorHigh
import com.compulsorycoach.ai.ui.theme.ErrorLow
import com.compulsorycoach.ai.ui.theme.ErrorMedium
import com.compulsorycoach.ai.ui.theme.NavyDeep
import com.compulsorycoach.ai.ui.theme.TealAccent
import com.compulsorycoach.ai.ui.theme.TealLight
import com.compulsorycoach.ai.ui.theme.TextPrimary
import com.compulsorycoach.ai.ui.theme.TextSecondary
import com.compulsorycoach.ai.ui.viewmodels.ElementDetailViewModel

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun ElementDetailScreen(
    onAnalyzeClick: (String) -> Unit,
    onBackClick: () -> Unit,
    viewModel: ElementDetailViewModel = hiltViewModel()
) {
    val element by viewModel.element.collectAsState()

    Scaffold(
        topBar = {
            TopAppBar(
                title = {
                    Text(
                        text = element?.name ?: "Elemento",
                        color = TextPrimary,
                        maxLines = 1
                    )
                },
                navigationIcon = {
                    IconButton(onClick = onBackClick) {
                        Icon(
                            Icons.AutoMirrored.Filled.ArrowBack,
                            contentDescription = "Atrás",
                            tint = TextPrimary
                        )
                    }
                },
                colors = TopAppBarDefaults.topAppBarColors(containerColor = NavyDeep)
            )
        },
        containerColor = BackgroundDark
    ) { padding ->
        val el = element
        if (el == null) {
            Box(
                modifier = Modifier.fillMaxSize().padding(padding),
                contentAlignment = Alignment.Center
            ) {
                CircularProgressIndicator(color = TealAccent)
            }
        } else {
            LazyColumn(
                modifier = Modifier.fillMaxSize().padding(padding),
                contentPadding = PaddingValues(bottom = 32.dp)
            ) {
                item { ElementHeader(el) }
                item { Spacer(modifier = Modifier.height(8.dp)) }
                item { SectionCard(title = "Objetivo") { Text(el.objective, style = MaterialTheme.typography.bodyMedium, color = TextPrimary) } }
                if (el.prerequisites.isNotEmpty()) {
                    item {
                        SectionCard(title = "Prerequisitos") {
                            el.prerequisites.forEach { prereq ->
                                BulletItem(text = prereq)
                            }
                        }
                    }
                }
                if (el.progressions.isNotEmpty()) {
                    item {
                        SectionCard(title = "Progresiones de Entrenamiento") {
                            el.progressions.forEachIndexed { i, prog ->
                                NumberedItem(number = i + 1, text = prog)
                            }
                        }
                    }
                }
                if (el.checklist.isNotEmpty()) {
                    item {
                        SectionCard(title = "Lista de Verificación") {
                            el.checklist.forEach { check ->
                                BulletItem(text = check, bullet = "✓")
                            }
                        }
                    }
                }
                if (el.commonErrors.isNotEmpty()) {
                    item {
                        SectionCard(title = "Errores Comunes") {
                            el.commonErrors.forEachIndexed { i, error ->
                                if (i > 0) {
                                    Divider(
                                        color = DividerColor,
                                        modifier = Modifier.padding(vertical = 10.dp)
                                    )
                                }
                                ErrorItem(error = error)
                            }
                        }
                    }
                }
                item {
                    Spacer(modifier = Modifier.height(16.dp))
                    Button(
                        onClick = { onAnalyzeClick(el.id) },
                        modifier = Modifier
                            .fillMaxWidth()
                            .padding(horizontal = 20.dp)
                            .height(56.dp),
                        shape = RoundedCornerShape(14.dp),
                        colors = ButtonDefaults.buttonColors(containerColor = TealAccent)
                    ) {
                        Icon(
                            imageVector = Icons.Default.PlayArrow,
                            contentDescription = null,
                            tint = Color.Black,
                            modifier = Modifier.size(22.dp)
                        )
                        Spacer(modifier = Modifier.width(8.dp))
                        Text(
                            text = "Analizar mi Video",
                            color = Color.Black,
                            fontWeight = FontWeight.Bold,
                            style = MaterialTheme.typography.titleMedium
                        )
                    }
                    Spacer(modifier = Modifier.height(8.dp))
                }
            }
        }
    }
}

@Composable
private fun ElementHeader(element: Element) {
    Card(
        modifier = Modifier
            .fillMaxWidth()
            .padding(horizontal = 16.dp, vertical = 8.dp),
        shape = RoundedCornerShape(16.dp),
        colors = CardDefaults.cardColors(containerColor = BackgroundCard)
    ) {
        Column(modifier = Modifier.padding(20.dp)) {
            Row(verticalAlignment = Alignment.CenterVertically) {
                InfoTag(label = "Nivel ${element.levelId}")
                Spacer(modifier = Modifier.width(8.dp))
                InfoTag(label = element.apparatusId.replaceFirstChar { it.uppercase() })
            }
            Spacer(modifier = Modifier.height(12.dp))
            Text(
                text = element.name,
                style = MaterialTheme.typography.headlineSmall,
                color = TealAccent,
                fontWeight = FontWeight.Bold
            )
        }
    }
}

@Composable
private fun SectionCard(title: String, content: @Composable () -> Unit) {
    Card(
        modifier = Modifier
            .fillMaxWidth()
            .padding(horizontal = 16.dp, vertical = 6.dp),
        shape = RoundedCornerShape(14.dp),
        colors = CardDefaults.cardColors(containerColor = BackgroundCard)
    ) {
        Column(modifier = Modifier.padding(16.dp)) {
            Text(
                text = title,
                style = MaterialTheme.typography.titleMedium,
                color = TealLight,
                fontWeight = FontWeight.SemiBold
            )
            Spacer(modifier = Modifier.height(10.dp))
            content()
        }
    }
}

@Composable
private fun BulletItem(text: String, bullet: String = "•") {
    Row(modifier = Modifier.padding(vertical = 3.dp)) {
        Text(text = bullet, color = TealAccent, fontWeight = FontWeight.Bold, modifier = Modifier.width(20.dp))
        Text(text = text, style = MaterialTheme.typography.bodyMedium, color = TextPrimary)
    }
}

@Composable
private fun NumberedItem(number: Int, text: String) {
    Row(modifier = Modifier.padding(vertical = 4.dp), verticalAlignment = Alignment.Top) {
        Box(
            modifier = Modifier
                .size(24.dp)
                .background(TealAccent.copy(alpha = 0.15f), shape = RoundedCornerShape(6.dp)),
            contentAlignment = Alignment.Center
        ) {
            Text(
                text = "$number",
                color = TealAccent,
                style = MaterialTheme.typography.labelLarge,
                fontWeight = FontWeight.Bold
            )
        }
        Spacer(modifier = Modifier.width(10.dp))
        Text(
            text = text,
            style = MaterialTheme.typography.bodyMedium,
            color = TextPrimary,
            modifier = Modifier.weight(1f)
        )
    }
}

@Composable
private fun ErrorItem(error: ElementError) {
    val (severityColor, severityLabel) = when (error.severity) {
        ErrorSeverity.HIGH -> Pair(ErrorHigh, "ALTO")
        ErrorSeverity.MEDIUM -> Pair(ErrorMedium, "MEDIO")
        ErrorSeverity.LOW -> Pair(ErrorLow, "BAJO")
    }
    Column {
        Row(verticalAlignment = Alignment.CenterVertically) {
            Box(
                modifier = Modifier
                    .background(severityColor.copy(alpha = 0.15f), RoundedCornerShape(6.dp))
                    .padding(horizontal = 8.dp, vertical = 2.dp)
            ) {
                Text(
                    text = severityLabel,
                    style = MaterialTheme.typography.labelLarge,
                    color = severityColor,
                    fontWeight = FontWeight.Bold
                )
            }
            Spacer(modifier = Modifier.width(8.dp))
            Text(
                text = "−${error.scoreImpact} pts",
                style = MaterialTheme.typography.bodySmall,
                color = severityColor
            )
        }
        Spacer(modifier = Modifier.height(6.dp))
        Text(
            text = error.description,
            style = MaterialTheme.typography.bodyMedium,
            color = TextPrimary,
            fontWeight = FontWeight.Medium
        )
        Spacer(modifier = Modifier.height(4.dp))
        Card(
            shape = RoundedCornerShape(8.dp),
            colors = CardDefaults.cardColors(containerColor = BackgroundCardLight)
        ) {
            Row(modifier = Modifier.padding(10.dp)) {
                Text(
                    text = "💡 ",
                    style = MaterialTheme.typography.bodySmall
                )
                Text(
                    text = error.correction,
                    style = MaterialTheme.typography.bodySmall,
                    color = TextSecondary
                )
            }
        }
    }
}
